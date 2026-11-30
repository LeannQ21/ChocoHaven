@extends('layouts.app')

@section('title', 'Add Staff')

@section('content')
<div class="page-heading">
    <div>
        <h1>Add Staff</h1>
        <p class="muted">Create a staff account for your chocolate shop.</p>
    </div>
</div>

<section class="card">
    <form
        method="POST"
        action="{{ route('staff.store') }}"
        enctype="multipart/form-data"
    >
        @csrf

        @include('staff._form', ['user' => null])
    </form>
</section>
@endsection