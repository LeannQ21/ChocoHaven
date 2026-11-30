<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Products') | ChocoHaven</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #faf6f2;
            color: #3e2723;
            font-family: Arial, sans-serif;
            line-height: 1.6;
        }

        header {
            background: #4e342e;
            color: white;
            padding: 18px 24px;
        }

        .header-inner {
            max-width: 1100px;
            margin: auto;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 18px;
        }

        header a {
            color: white;
            text-decoration: none;
        }

        header form {
            margin: 0;
        }

        .account {
            margin-left: auto;
        }

        main {
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 24px;
            border: 1px solid #eadfd8;
            border-radius: 12px;
        }

        h1 {
            margin-top: 0;
        }

        a {
            color: #795548;
        }

        .toolbar,
        .actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
        }

        .toolbar {
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .button,
        button {
            display: inline-block;
            background: #6d4c41;
            color: white;
            border: 0;
            border-radius: 6px;
            padding: 9px 14px;
            font: inherit;
            text-decoration: none;
            cursor: pointer;
        }

        .danger {
            background: #a33333;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px;
            border-bottom: 1px solid #eadfd8;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background: #f5eee8;
        }

        .product-image,
        .placeholder {
            width: 80px;
            height: 80px;
            border-radius: 8px;
        }

        .product-image {
            object-fit: cover;
        }

        .placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            background: #efebe9;
            color: #795548;
            font-size: 12px;
            text-align: center;
            border: 1px dashed #bcaaa4;
        }

        .field {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 6px;
        }

        input {
            display: block;
            width: 100%;
            max-width: 600px;
            padding: 10px;
            border: 1px solid #bcaaa4;
            border-radius: 6px;
            font: inherit;
        }

        .error {
            color: #b71c1c;
            margin-top: 5px;
            font-size: 14px;
        }

        .help {
            color: #6b625d;
            font-size: 14px;
        }

        .success {
            padding: 12px 16px;
            margin-bottom: 20px;
            background: #e8f5e9;
            color: #256029;
            border-radius: 6px;
        }

        .out-of-stock {
            color: #b71c1c;
            font-weight: bold;
        }

        .pagination {
            margin-top: 20px;
        }

        .pagination svg {
            width: 20px;
            height: 20px;
        }

        footer {
            text-align: center;
            padding: 24px;
            color: #795548;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <header>
        <div class="header-inner">
            <a href="{{ url('/') }}"><strong>ChocoHaven</strong></a>
            <a href="{{ route('products.index') }}">Products</a>

            @if (Route::has('dashboard'))
                <a href="{{ route('dashboard') }}">Dashboard</a>
            @endif

            @auth
                <span class="account">
                    {{ auth()->user()->full_name ?? auth()->user()->name }}
                </span>

                @if (Route::has('logout'))
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">Log Out</button>
                    </form>
                @endif
            @endauth
        </div>
    </header>

    <main>
        @if (session('success'))
            <div class="success" role="status">
                {{ session('success') }}
            </div>
        @endif

        <div class="card">
            @yield('content')
        </div>
    </main>

    <footer>ChocoHaven — Chocolate Product Management</footer>
</body>

</html>