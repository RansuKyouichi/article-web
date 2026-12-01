@extends('backoffice._layouts.main')

@section('contents')

<div class="password-page">

    <div class="password-heading">
        <span class="password-eyebrow">ADMIN SECURITY</span>
        <h3>Change Password</h3>
        <p>Update your admin password to keep your account secure.</p>
    </div>

    <div class="password-card">

        <div class="password-card-heading">
            <i class="bi bi-shield-lock"></i>
            <div>
                <h5>Password Settings</h5>
                <p>Enter your current password and choose a new one.</p>
            </div>
        </div>

        <form action="{{ route('backoffice.profile.password.update') }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="password-label">Current Password <span>*</span></label>

                <input type="password"
                       name="current_password"
                       class="form-control password-input @error('current_password') is-invalid @enderror"
                       placeholder="Enter current password"
                       autocomplete="current-password"
                       required>

                @error('current_password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="password-label">New Password <span>*</span></label>

                <input type="password"
                       name="password"
                       class="form-control password-input @error('password') is-invalid @enderror"
                       placeholder="Enter new password"
                       autocomplete="new-password"
                       required>

                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                <small class="password-help">Must contain at least 8 characters.</small>
            </div>

            <div class="mb-4">
                <label class="password-label">Confirm New Password <span>*</span></label>

                <input type="password"
                       name="password_confirmation"
                       class="form-control password-input"
                       placeholder="Re-enter new password"
                       autocomplete="new-password"
                       required>
            </div>

            <div class="password-notice">
                <i class="bi bi-info-circle"></i>
                <span>Your current password is required to confirm this change.</span>
            </div>

            <div class="password-actions">

                <a href="{{ route('backoffice.profile.details') }}"
                   class="password-cancel">
                    Cancel
                </a>

                <button type="submit" class="password-submit">
                    <i class="bi bi-check-lg"></i>
                    Update Password
                </button>

            </div>

        </form>

    </div>

</div>

@endsection

@section('page-styles')

<style>
.password-page {
    max-width: 1000px;
    margin: 0 auto;
    padding: 35px 40px;
}

.password-heading {
    margin-bottom: 28px;
}

.password-eyebrow {
    color: var(--accent-color);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.7px;
}

.password-heading h3 {
    margin: 7px 0;
    color: var(--primary-color);
    font-family: 'Playfair Display', serif;
    font-size: 29px;
    font-weight: 700;
}

.password-heading p {
    margin: 0;
    color: var(--muted-color);
    font-size: 13px;
}

.password-card {
    padding: 30px;
    background: var(--surface-color);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    box-shadow: 0 4px 18px rgba(32,32,32,.035);
}

.password-card-heading {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 28px;
}

.password-card-heading > i {
    color: var(--accent-color);
    font-size: 26px;
}

.password-card-heading h5 {
    color: var(--primary-color);
    font-size: 15px;
    font-weight: 700;
    margin-bottom: 5px;
}

.password-card-heading p {
    color: var(--muted-color);
    font-size: 12px;
    margin: 0;
}

.password-label {
    display: block;
    margin-bottom: 9px;
    color: var(--primary-color);
    font-size: 12px;
    font-weight: 700;
}

.password-label span {
    color: var(--accent-color);
}

.password-input {
    min-height: 45px;
    padding: 10px 13px;
    border: 1px solid var(--border-color);
    border-radius: 7px;
    background: #FDFCFA;
    color: var(--text-color);
    font-size: 13px;
}

.password-input:focus {
    border-color: var(--accent-color);
    box-shadow: 0 0 0 3px rgba(200,117,77,.12);
    background: white;
}

.password-help {
    display: block;
    margin-top: 7px;
    color: var(--muted-color);
    font-size: 11px;
}

.password-notice {
    display: flex;
    gap: 10px;
    padding: 14px;
    margin-bottom: 25px;
    border-radius: 8px;
    background: var(--accent-light);
    color: #87543B;
    font-size: 12px;
    line-height: 1.6;
}

.password-notice i {
    font-size: 16px;
}

.password-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding-top: 22px;
    border-top: 1px solid var(--border-color);
}

.password-cancel,
.password-submit {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 11px 17px;
    border-radius: 7px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
}

.password-cancel {
    border: 1px solid var(--border-color);
    background: white;
    color: var(--muted-color);
}

.password-submit {
    border: 1px solid var(--accent-color);
    background: var(--accent-color);
    color: white;
}

@media(max-width: 576px) {
    .password-page {
        padding: 20px 14px;
    }

    .password-card {
        padding: 20px;
    }

    .password-actions {
        flex-direction: column-reverse;
    }

    .password-actions a,
    .password-actions button {
        width: 100%;
    }
}
</style>

@endsection