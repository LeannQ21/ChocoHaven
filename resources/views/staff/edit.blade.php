@extends('layouts.app')

@section('title', 'Edit Staff')

@section('content')
<div class="page-heading">
    <div>
        <h1>Edit Staff</h1>
        <p class="muted">Update staff information and profile photo.</p>
    </div>
</div>

<section class="card">
    <form
        method="POST"
        action="{{ route('staff.update', $user) }}"
        enctype="multipart/form-data"
    >
        @csrf
        @method('PUT')

        @include('staff._form', ['user' => $user])
    </form>
</section>
@endsection