@extends('layouts.app')

@section('title', $customer->exists ? 'Edit Customer' : 'Add Customer')

@section('content')
<section class="card" style="max-width:720px; margin:auto;">
    <h1>
        {{ $customer->exists ? 'Edit Customer' : 'Add Customer' }}
    </h1>

    <form
        method="POST"
        action="{{ $customer->exists
            ? route('customers.update', $customer)
            : route('customers.store') }}"
    >
        @csrf

        @if ($customer->exists)
            @method('PUT')
        @endif

        <div class="form-group">
            <label for="full_name">Full Name</label>

            <input
                id="full_name"
                name="full_name"
                type="text"
                maxlength="100"
                value="{{ old('full_name', $customer->full_name) }}"
                required
            />

            @error('full_name')
                <p class="muted">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">Email</label>

            <input
                id="email"
                name="email"
                type="email"
                maxlength="100"
                value="{{ old('email', $customer->email) }}"
                required
            />

            @error('email')
                <p class="muted">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="phone">
                Phone Number
                <span class="muted">(Optional)</span>
            </label>

            <input
                id="phone"
                name="phone"
                type="tel"
                maxlength="20"
                value="{{ old('phone', $customer->phone) }}"
            />

            @error('phone')
                <p class="muted">{{ $message }}</p>
            @enderror
        </div>

        <button class="btn" type="submit">
            {{ $customer->exists ? 'Update Customer' : 'Save Customer' }}
        </button>

        <a class="btn btn-secondary" href="{{ route('customers.index') }}">
            Cancel
        </a>
    </form>
</section>
@endsection