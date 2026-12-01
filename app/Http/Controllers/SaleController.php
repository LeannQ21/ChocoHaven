<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(): View
    {
        $sales = Sale::with(['product', 'customer', 'staff'])
            ->latest('id')
            ->paginate(15);

        return view('sales.index', compact('sales'));
    }

    public function create(): View
    {
        $products = Product::where('stock_quantity', '>', 0)
            ->orderBy('name')
            ->get();

        $customers = Customer::orderBy('full_name')->get();

        return view('sales.create', compact('products', 'customers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => [
                'required',
                'integer',
                Rule::exists('products', 'id')->whereNull('deleted_at'),
            ],
            'customer_id' => [
                'nullable',
                'integer',
                Rule::exists('customers', 'id')->whereNull('deleted_at'),
            ],
            'quantity' => [
                'required',
                'integer',
                'min:1',
                'max:2147483647',
            ],
        ]);

        $sale = DB::transaction(function () use ($data, $request) {
            $product = Product::whereKey($data['product_id'])
                ->lockForUpdate()
                ->first();

            if (! $product) {
                throw ValidationException::withMessages([
                    'product_id' => 'This chocolate is no longer available.',
                ]);
            }

            $quantity = (int) $data['quantity'];

            if ($quantity > $product->stock_quantity) {
                throw ValidationException::withMessages([
                    'quantity' => "Only {$product->stock_quantity} units are available.",
                ]);
            }

            $customer = null;

            if (isset($data['customer_id'])) {
                $customer = Customer::whereKey($data['customer_id'])
                    ->lockForUpdate()
                    ->first();

                if (! $customer) {
                    throw ValidationException::withMessages([
                        'customer_id' => 'This customer is no longer available.',
                    ]);
                }
            }

            // Convert the stored two-decimal price into integer centavos.
            $unitCents = (int) round((float) $product->price * 100);

            if ($unitCents < 0) {
                throw ValidationException::withMessages([
                    'product_id' => 'Correct this chocolate’s price before selling it.',
                ]);
            }

            // DECIMAL(10,2) allows a maximum of 99,999,999.99.
            if (
                $unitCents > 0
                && $quantity > intdiv(9999999999, $unitCents)
            ) {
                throw ValidationException::withMessages([
                    'quantity' => 'The total is too large. Reduce the quantity.',
                ]);
            }

            $totalCents = $unitCents * $quantity;

            $total = intdiv($totalCents, 100).'.'
                .str_pad((string) ($totalCents % 100), 2, '0', STR_PAD_LEFT);

            $updated = Product::whereKey($product->id)
                ->where('stock_quantity', '>=', $quantity)
                ->decrement('stock_quantity', $quantity);

            if ($updated !== 1) {
                throw ValidationException::withMessages([
                    'quantity' => 'Stock changed. Refresh the page and try again.',
                ]);
            }

            return Sale::create([
                'product_id' => $product->id,
                'customer_id' => $customer?->id,
                'sold_by' => $request->user()->id,
                'quantity' => $quantity,
                'total_price' => $total,
            ]);
        }, 3);

        return redirect()
            ->route('sales.index')
            ->with('success', "Sale #{$sale->id} recorded successfully.");
    }
}