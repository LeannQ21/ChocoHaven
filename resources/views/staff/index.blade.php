@extends('layouts.app')

@section('title', 'Staff Accounts')

@push('styles')
<style>
    .staff-person {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .staff-avatar {
        width: 56px;
        height: 56px;
        flex-shrink: 0;
        border-radius: 50%;
        object-fit: cover;
    }

    .staff-placeholder {
        display: grid;
        place-items: center;
        background: #f1e5d2;
        font-size: 22px;
        font-weight: bold;
    }

    .staff-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .staff-pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 24px;
    }

    .staff-current {
        font-size: 12px;
        color: var(--muted);
    }
</style>
@endpush

@section('content')
<div class="page-heading">
    <div>
        <h1>Staff Accounts</h1>
        <p class="muted">Manage staff information and profile photos.</p>
    </div>

    <a href="{{ route('staff.create') }}" class="btn">
        + Add Staff
    </a>
</div>

<section class="card">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Staff member</th>
                    <th>Username</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>
                            <div class="staff-person">
                                @if ($user->avatar)
                                    <img
                                        src="{{ asset('storage/'.$user->avatar) }}"
                                        alt=""
                                        class="staff-avatar"
                                    >
                                @else
                                    <span
                                        class="staff-avatar staff-placeholder"
                                        aria-hidden="true"
                                    >
                                        {{ mb_strtoupper(mb_substr($user->full_name, 0, 1)) }}
                                    </span>
                                @endif

                                <div>
                                    <strong>{{ $user->full_name }}</strong>

                                    @if ($user->is(auth()->user()))
                                        <div class="staff-current">
                                            Your account
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </td>

                        <td>{{ $user->username }}</td>

                        <td>
                            <div class="staff-actions">
                                <a
                                    href="{{ route('staff.edit', $user) }}"
                                    class="btn btn-secondary"
                                >
                                    Edit
                                </a>

                                @unless ($user->is(auth()->user()))
                                    <form
                                        method="POST"
                                        action="{{ route('staff.destroy', $user) }}"
                                        class="inline-form"
                                        onsubmit="return confirm('Delete this staff account?');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-danger"
                                        >
                                            Delete
                                        </button>
                                    </form>
                                @endunless
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="muted">
                            No staff accounts found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($users->total() > 0)
        <div class="staff-pagination">
            <span class="muted">
                Showing {{ $users->firstItem() }}–{{ $users->lastItem() }}
                of {{ $users->total() }} staff accounts
            </span>

            @if ($users->hasPages())
                <div class="staff-actions">
                    @if ($users->previousPageUrl())
                        <a
                            href="{{ $users->previousPageUrl() }}"
                            class="btn btn-secondary"
                        >
                            Previous
                        </a>
                    @endif

                    @if ($users->nextPageUrl())
                        <a
                            href="{{ $users->nextPageUrl() }}"
                            class="btn btn-secondary"
                        >
                            Next
                        </a>
                    @endif
                </div>
            @endif
        </div>
    @endif
</section>
@endsection