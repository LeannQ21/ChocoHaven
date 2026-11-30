@php
    $editing = isset($user) && $user->exists;
@endphp

<div class="form-grid">
    <div class="form-group">
        <label for="full_name">Full name</label>

        <input
            id="full_name"
            name="full_name"
            type="text"
            value="{{ old('full_name', $user->full_name ?? '') }}"
            maxlength="100"
            autocomplete="off"
            required
        >
    </div>

    <div class="form-group">
        <label for="username">Username</label>

        <input
            id="username"
            name="username"
            type="text"
            value="{{ old('username', $user->username ?? '') }}"
            maxlength="50"
            pattern="[A-Za-z0-9_-]+"
            title="Use letters, numbers, underscores, or hyphens."
            autocomplete="off"
            autocapitalize="none"
            spellcheck="false"
            required
        >
    </div>

    <div class="form-group">
        <label for="password">
            {{ $editing ? 'New password' : 'Password' }}
        </label>

        <input
            id="password"
            name="password"
            type="password"
            minlength="12"
            maxlength="72"
            autocomplete="new-password"
            @required(! $editing)
        >
    </div>

    <div class="form-group">
        <label for="password_confirmation">Confirm password</label>

        <input
            id="password_confirmation"
            name="password_confirmation"
            type="password"
            minlength="12"
            maxlength="72"
            autocomplete="new-password"
            @required(! $editing)
        >
    </div>
</div>

<p class="muted" style="margin-top: 0; font-size: 13px;">
    @if ($editing)
        Leave both password fields blank to keep the current password.
    @else
        Use a password between 12 and 72 characters.
    @endif
</p>

<div class="form-group">
    <label for="avatar">Profile photo (optional)</label>

    @if ($editing && $user->avatar)
        <img
            src="{{ asset('storage/'.$user->avatar) }}"
            alt="Current profile photo"
            style="width: 72px; height: 72px; object-fit: cover; border-radius: 50%; display: block; margin-bottom: 12px;"
        >
    @endif

    <input
        id="avatar"
        name="avatar"
        type="file"
        accept="image/jpeg,image/png,image/webp"
        aria-describedby="avatar-help"
    >

    <p id="avatar-help" class="muted" style="font-size: 13px;">
        JPG, PNG, or WebP, up to 2 MB and 4096 × 4096 pixels.
        Photos are cropped to a square.
        @if ($editing)
            Leave empty to keep the current photo.
        @endif
    </p>
</div>

<div style="display: flex; flex-wrap: wrap; gap: 12px;">
    <button type="submit" class="btn">
        {{ $editing ? 'Save Changes' : 'Create Staff' }}
    </button>

    <a href="{{ route('staff.index') }}" class="btn btn-secondary">
        Cancel
    </a>
</div>