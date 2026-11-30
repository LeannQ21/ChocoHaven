@extends('layouts.app')

@section('title', 'Customers')

@section('content')
<section class="card">
    <div class="page-heading">
        <div>
            <h1>Customers</h1>
            <p class="muted">
                Manage customer details and preserve sales history.
            </p>
        </div>

        <a class="btn" href="{{ route('customers.create') }}">
            Add Customer
        </a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Sales</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($customers as $customer)
                    <tr>
                        <td>{{ $customer->full_name }}</td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->phone ?: '—' }}</td>
                        <td>{{ $customer->sales_count }}</td>
                        <td>
                            <a href="{{ route('customers.edit', $customer) }}">
                                Edit
                            </a>

                            <form
                                method="POST"
                                action="{{ route('customers.destroy', $customer) }}"
                                style="display:inline;"
                                onsubmit="return confirm(
                                    'Archive this customer? Existing sales will be preserved.'
                                );"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger">
                                    Archive
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            No customers yet. Add your first customer.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($customers->hasPages())
        {{ $customers->links('pagination::simple-default') }}
    @endif
</section>
@endsection