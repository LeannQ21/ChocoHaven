@extends('layouts.products')

@section('title', 'Products')

@section('product-content')
    <div class="toolbar">
        <div>
            <h1>Chocolate Products</h1>
            <p>Manage product prices, stock, and images.</p>
        </div>

        <a class="button" href="{{ route('products.create') }}">
            Add Product
        </a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>
                            @if ($product->image)
                                <img class="product-image" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                            @else
                                <div class="placeholder" role="img" aria-label="No product image">
                                    No image
                                </div>
                            @endif
                        </td>

                        <td>{{ $product->name }}</td>

                        <td>
                            ₱{{ number_format((float) $product->price, 2) }}
                        </td>

                        <td>
                            @if ($product->stock_quantity === 0)
                                <span class="out-of-stock">Out of stock</span>
                            @else
                                {{ number_format($product->stock_quantity) }}
                            @endif
                        </td>

                        <td>
                            <div class="actions">
                                <a href="{{ route('products.edit', $product) }}">
                                    Edit
                                </a>

                                <form method="POST" action="{{ route('products.destroy', $product) }}"
                                    onsubmit="return confirm('Archive this product? Its previous sales will be preserved.');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="danger">
                                        Archive
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            No products yet. Add your first chocolate product.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($products->hasPages())
        <div class="pagination">
            {{ $products->links('pagination::simple-default') }}
        </div>
    @endif
@endsection