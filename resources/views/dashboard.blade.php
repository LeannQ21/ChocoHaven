@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-heading">
    <div>
        <h1>Dashboard</h1>

        <p class="muted">
            Welcome back, {{ auth()->user()->full_name }}.
        </p>
    </div>
</div>

<section class="card">
    <h2>Welcome to ChocoHaven</h2>

    <p class="muted">
        Manage your chocolate shop using the navigation above.
    </p>

    <p>
        Signed in as
        <strong>{{ auth()->user()->username }}</strong>.
    </p>
</section>
@endsection