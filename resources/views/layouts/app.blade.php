<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') | ChocoHaven</title>

    <style>
        :root {
            --brown: #482c23;
            --cream: #faf6ef;
            --gold: #bb914f;
            --border: #e5dbce;
            --muted: #71665f;
        }

        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: var(--cream); color: var(--brown); }
        a { color: var(--brown); }
        button, input, select, textarea { font: inherit; }
        button, .btn { cursor: pointer; }
        h1, h2, h3 { margin-top: 0; }
        p { line-height: 1.6; }

        .header { background: var(--brown); color: white; padding: 20px 24px; }
        .header-inner { max-width: 1120px; margin: auto; display: flex; align-items: center; justify-content: space-between; gap: 20px; }
        .brand { color: white; text-decoration: none; font: bold 28px Georgia, serif; }
        .brand small { display: block; margin-top: 5px; font: 12px Arial, sans-serif; color: #ead8b9; }
        .staff-info { display: flex; align-items: center; gap: 16px; }
        .inline-form { margin: 0; }

        .navigation { background: white; border-bottom: 1px solid var(--border); }
        .nav-inner { max-width: 1120px; margin: auto; padding: 12px 24px; display: flex; flex-wrap: wrap; gap: 8px; }
        .nav-link { padding: 10px 14px; border-radius: 6px; text-decoration: none; }
        .nav-link:hover, .nav-link.active { background: #f1e5d2; }

        .container { max-width: 1120px; margin: 32px auto; padding: 0 24px; }
        .card { background: white; padding: 28px; border: 1px solid var(--border); border-radius: 12px; box-shadow: 0 6px 20px rgba(72, 44, 35, .05); }
        .auth-card { max-width: 440px; margin: 60px auto; }
        .muted { color: var(--muted); }
        .page-heading { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-bottom: 24px; }

        .form-group { margin-bottom: 20px; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; }
        label { display: block; font-weight: bold; margin-bottom: 8px; }
        input, select, textarea { width: 100%; padding: 12px; border: 1px solid #baada0; border-radius: 6px; background: white; color: var(--brown); }
        input:focus, select:focus, textarea:focus { outline: 2px solid var(--gold); outline-offset: 2px; }
        input[type="checkbox"], input[type="radio"] { width: auto; }
        input[type="file"] { padding: 9px; }

        .btn { display: inline-block; padding: 12px 18px; border: 1px solid transparent; border-radius: 6px; background: var(--brown); color: white; text-decoration: none; font-weight: bold; text-align: center; }
        .btn:hover { background: #654236; }
        .btn-secondary { background: #f1e5d2; color: var(--brown); }
        .btn-secondary:hover { background: #e5d2b4; }
        .btn-danger { background: #a12626; color: white; }
        .btn-danger:hover { background: #811e1e; }
        .btn-block { width: 100%; }
        .btn:focus-visible, a:focus-visible { outline: 3px solid var(--gold); outline-offset: 3px; }

        .alert { padding: 16px; border-radius: 8px; margin-bottom: 24px; }
        .alert-success { background: #eaf5ec; color: #245b32; border: 1px solid #b7d8be; }
        .alert-error { background: #fff0ee; color: #962b20; border: 1px solid #efc0ba; }
        .alert ul { margin: 0; padding-left: 20px; }

        .table-wrapper { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 14px; text-align: left; border-bottom: 1px solid var(--border); }
        th { background: #f6eee2; }
        .footer { padding: 24px; text-align: center; color: var(--muted); font-size: 13px; }

        @media (max-width: 640px) {
            .header-inner, .staff-info { flex-wrap: wrap; }
            .container { padding: 0 16px; }
            .card { padding: 22px; }
            .auth-card { margin: 32px auto; }
            .form-grid { grid-template-columns: 1fr; }
        }
    </style>

    @stack('styles')
</head>
<body>
    <header class="header">
        <div class="header-inner">
            <a href="{{ route('home') }}" class="brand">
                ChocoHaven
                <small>Chocolate Shop Point of Sale</small>
            </a>

            @auth
                <div class="staff-info">
                    <span>{{ auth()->user()->full_name }}</span>

                    <form method="POST"
                          action="{{ route('logout') }}"
                          class="inline-form">
                        @csrf
                        <button type="submit" class="btn btn-secondary">
                            Log out
                        </button>
                    </form>
                </div>
            @endauth
        </div>
    </header>

    @auth
        <nav class="navigation" aria-label="Main navigation">
            <div class="nav-inner">
                @foreach ([
                    'dashboard' => 'Dashboard',
                    'products.index' => 'Chocolates',
                    'customers.index' => 'Customers',
                    'staff.index' => 'Staff',
                    'sales.create' => 'Record Sale',
                    'sales.index' => 'Sales History',
                ] as $routeName => $label)
                    @if (Route::has($routeName))
                        <a href="{{ route($routeName) }}"
                           class="nav-link {{ request()->routeIs($routeName) ? 'active' : '' }}">
                            {{ $label }}
                        </a>
                    @endif
                @endforeach
            </div>
        </nav>
    @endauth

    <main class="container">
        @if (session('success'))
            <div class="alert alert-success" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="footer">
        &copy; {{ date('Y') }} ChocoHaven
    </footer>

    @stack('scripts')
</body>
</html>