@extends('layouts.app')

@section('title', 'Staff Login')

@push('styles')
<style>
    .login-mark {
        width: 52px;
        height: 52px;
        background: #f1e5d2;
        border-radius: 12px;
        display: grid;
        place-items: center;
        margin-bottom: 24px;
        font: 26px Georgia, serif;
    }

    .login-heading {
        font: bold 29px Georgia, serif;
        margin-bottom: 8px;
    }

    .login-description {
        font-size: 14px;
        margin-bottom: 28px;
    }

    .login-note {
        text-align: center;
        font-size: 12px;
        color: var(--muted);
        margin: 18px 0 0;
    }
</style>
@endpush

@section('content')
<section class="card auth-card" aria-labelledby="login-heading">
    <div class="login-mark" aria-hidden="true">C</div>

    <h1 id="login-heading" class="login-heading">Welcome back.</h1>

    <p class="muted login-description">
        Sign in to manage your chocolate shop.
    </p>

    <form method="POST" action="{{ route('login.store') }}">
        @csrf

        <div class="form-group">
            <label for="username">Username</label>

            <input
                id="username"
                name="username"
                type="text"
                value="{{ old('username') }}"
                maxlength="50"
                autocomplete="username"
                autocapitalize="none"
                spellcheck="false"
                aria-invalid="{{ $errors->has('username') ? 'true' : 'false' }}"
                required
                autofocus
            >
        </div>

        <div class="form-group">
            <label for="password">Password</label>

            <input
                id="password"
                name="password"
                type="password"
                maxlength="72"
                autocomplete="current-password"
                aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                required
            >
        </div>

        <button type="submit" class="btn btn-block">
            Sign in
        </button>
    </form>

    <p class="login-note">Staff access only.</p>
</section>
@endsection