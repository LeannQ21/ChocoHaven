@extends('layouts.products')

@section('title', $product->exists ? 'Edit Product' : 'Add Product')

@section('product-content')
    <h1>{{ $product->exists ? 'Edit Product' : 'Add Product' }}</h1>

    <p>Enter the chocolate's name, selling price, and available stock.</p>

    <form method="POST" action="{{ $product->exists
        ? route('products.update', $product)
        : route('products.store') }}" enctype="multipart/form-data" novalidate>
        @csrf

        @if ($product->exists)
            @method('PUT')
        @endif

        <div class="field">
            <label for="name">Product Name</label>

            <input id="name" name="name" type="text" value="{{ old('name', $product->name) }}" maxlength="100" required
                autofocus>

            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="price">Price (₱)</label>

            <input id="price" name="price" type="number" value="{{ old('price', $product->price) }}" min="0.01"
                max="99999999.99" step="0.01" required>

            @error('price')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="stock_quantity">Stock Quantity</label>

            <input id="stock_quantity" name="stock_quantity" type="number"
                value="{{ old('stock_quantity', $product->stock_quantity) }}" min="0" max="4294967295" step="1" required>

            @error('stock_quantity')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="image">Product Image (optional)</label>

            <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp" aria-describedby="image-help">

            <p id="image-help" class="help">
                JPEG, PNG, or WebP. Maximum 2 MB and 4096 pixels per side.
                @if ($product->exists)
                    Leave empty to keep the current image.
                @endif
            </p>

            @error('image')
                <div class="error">{{ $message }}</div>
            @enderror

            @if ($product->image)
                <p>Current image:</p>

                <img class="product-image" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
            @endif
        </div>

        <div class="actions">
            <button type="submit">
                {{ $product->exists ? 'Update Product' : 'Save Product' }}
            </button>

            <a href="{{ route('products.index') }}">Cancel</a>
        </div>
    </form>
@endsection