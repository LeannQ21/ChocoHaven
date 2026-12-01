@extends('layouts.app')

@section('title', 'Record Sale')

@section('content')
<div class="page-heading">
    <div>
        <h1>Record Sale</h1>
        <p class="muted">Choose a chocolate and enter the quantity.</p>
    </div>

    <a href="{{ route('sales.index') }}" class="btn btn-secondary">
        Sales History
    </a>
</div>

<section class="card">
    @if ($products->isEmpty())
        <p class="muted">
            Add stock to a chocolate product before recording a sale.
        </p>

        <a href="{{ route('products.index') }}" class="btn">
            Manage Chocolates
        </a>
    @else
        <form method="POST" action="{{ route('sales.store') }}">
            @csrf

            <div class="form-group">
                <label for="product_id">Chocolate</label>

                <select id="product_id" name="product_id" required>
                    <option value="">Select a chocolate</option>

                    @foreach ($products as $product)
                        <option
                            value="{{ $product->id }}"
                            data-price="{{ $product->price }}"
                            data-stock="{{ $product->stock_quantity }}"
                            @selected((string) old('product_id') === (string) $product->id)
                        >
                            {{ $product->name }}
                            — ₱{{ number_format((float) $product->price, 2) }}
                            — {{ $product->stock_quantity }} available
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="customer_id">Customer (optional)</label>

                    <select id="customer_id" name="customer_id">
                        <option value="">Walk-in customer</option>

                        @foreach ($customers as $customer)
                            <option
                                value="{{ $customer->id }}"
                                @selected((string) old('customer_id') === (string) $customer->id)
                            >
                                {{ $customer->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="quantity">Quantity</label>

                    <input
                        id="quantity"
                        name="quantity"
                        type="number"
                        min="1"
                        step="1"
                        value="{{ old('quantity', 1) }}"
                        aria-describedby="stock-help"
                        required
                    >

                    <p id="stock-help" class="muted"></p>
                </div>
            </div>

            <div style="border-top: 1px solid var(--border); padding-top: 20px; margin-bottom: 24px;">
                <span class="muted">Total</span>
                <h2 id="sale-total" style="margin-top: 8px;">₱0.00</h2>
            </div>

            <button type="submit" class="btn">Record Sale</button>

            <a href="{{ route('sales.index') }}" class="btn btn-secondary">
                Cancel
            </a>
        </form>
    @endif
</section>
@endsection

@push('scripts')
<script>
(() => {
    const product = document.getElementById('product_id');
    const quantity = document.getElementById('quantity');

    if (!product || !quantity) return;

    const updateSummary = () => {
        const selected = product.options[product.selectedIndex];
        const price = Number(selected.dataset.price || 0);
        const stock = Number(selected.dataset.stock || 0);
        const count = Number(quantity.value);

        const total = Number.isInteger(count) && count > 0
            ? price * count
            : 0;

        document.getElementById('sale-total').textContent =
            total.toLocaleString('en-PH', {
                style: 'currency',
                currency: 'PHP'
            });

        document.getElementById('stock-help').textContent =
            product.value ? `${stock} units available.` : '';

        if (product.value) {
            quantity.max = String(stock);
        } else {
            quantity.removeAttribute('max');
        }
    };

    product.addEventListener('change', updateSummary);
    quantity.addEventListener('input', updateSummary);
    updateSummary();
})();
</script>
@endpush