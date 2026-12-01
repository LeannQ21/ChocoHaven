@extends('layouts.app')

@section('title', 'Sales History')

@section('content')
<div class="page-heading">
    <div>
        <h1>Sales History</h1>
        <p class="muted">Review recorded chocolate purchases.</p>
    </div>

    <a href="{{ route('sales.create') }}" class="btn">
        + Record Sale
    </a>
</div>

<section class="card">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Sale #</th>
                    <th>Chocolate</th>
                    <th>Customer</th>
                    <th>Staff</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Date (PHT)</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($sales as $sale)
                    <tr>
                        <td>{{ $sale->id }}</td>

                        <td>
                            {{ $sale->product?->name ?? 'Unavailable product' }}
                        </td>

                        <td>
                            {{ $sale->customer?->full_name ?? 'Walk-in' }}
                        </td>

                        <td>
                            {{ $sale->staff?->full_name ?? 'Unavailable staff' }}
                        </td>

                        <td>{{ $sale->quantity }}</td>

                        <td>
                            ₱{{ number_format((float) $sale->total_price, 2) }}
                        </td>

                        <td>
                            {{ $sale->created_at->timezone('Asia/Manila')->format('M d, Y h:i A') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="muted">
                            No sales recorded yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($sales->total() > 0)
        <div style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-top: 24px;">
            <p class="muted">
                Showing {{ $sales->firstItem() }}–{{ $sales->lastItem() }}
                of {{ $sales->total() }} sales
            </p>

            <div>
                @if ($sales->previousPageUrl())
                    <a
                        href="{{ $sales->previousPageUrl() }}"
                        class="btn btn-secondary"
                    >
                        Previous
                    </a>
                @endif

                @if ($sales->nextPageUrl())
                    <a
                        href="{{ $sales->nextPageUrl() }}"
                        class="btn btn-secondary"
                    >
                        Next
                    </a>
                @endif
            </div>
        </div>
    @endif
</section>
@endsection