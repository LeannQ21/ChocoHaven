@extends('layouts.app')

@push('styles')
    <style>
        .products-module .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }

        .products-module .actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .products-module .actions form {
            margin: 0;
        }

        .products-module .button,
        .products-module button {
            display: inline-block;
            padding: 10px 16px;
            border: 0;
            border-radius: 6px;
            background: var(--brown);
            color: white;
            font: inherit;
            text-decoration: none;
            cursor: pointer;
        }

        .products-module .danger {
            background: #a12626;
        }

        .products-module .table-wrap {
            overflow-x: auto;
        }

        .products-module .product-image,
        .products-module .placeholder {
            width: 80px;
            height: 80px;
            border-radius: 8px;
        }

        .products-module .product-image {
            object-fit: cover;
        }

        .products-module .placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            background: #efebe9;
            color: #795548;
            border: 1px dashed #bcaaa4;
            font-size: 12px;
            text-align: center;
        }

        .products-module .field {
            margin-bottom: 20px;
        }

        .products-module .help {
            color: var(--muted);
            font-size: 14px;
        }

        .products-module .error {
            margin-top: 6px;
            color: #a12626;
            font-size: 14px;
        }

        .products-module .out-of-stock {
            color: #a12626;
            font-weight: bold;
        }

        .products-module .pagination {
            margin-top: 20px;
        }

        .products-module .pagination svg {
            width: 20px;
            height: 20px;
        }
    </style>
@endpush

@section('content')
    <section class="card products-module">
        @yield('product-content')
    </section>
@endsection