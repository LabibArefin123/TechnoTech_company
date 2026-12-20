
@extends('frontend.layouts.shared')

@section('title', 'Confirm Password | TechnoTech Engineering Ltd')

@section('auth-page-class', 'architect-login-page auth-recovery-page auth-confirm-page')

@section('auth-right-panel')

    <section class="login-panel auth-recovery-panel">

        <div class="login-panel-inner">

            <div class="auth-form-icon">
                <i data-lucide="shield-check"></i>
            </div>

            <div class="login-heading">

                <span class="login-overline">SECURE VERIFICATION</span>

                <h2>
                    Confirm your <span>identity.</span>
                </h2>

                <p>
                    One more step to keep your account secure.
                </p>

            </div>

            <div class="auth-information-message">
                <i data-lucide="lock-keyhole"></i>

                <p>
                    This is a protected area of the application.
                    Please confirm your current password before continuing.
                </p>
            </div>

            <form method="POST" action="{{ route('password.confirm') }}" class="auth-recovery-form">

                @csrf

                <div class="login-field">

                    <label for="password">Current Password</label>

                    <div class="login-input-wrapper">

                        <i data-lucide="lock"></i>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your current password"
                            autocomplete="current-password"
                            required
                            autofocus
                        >

                    </div>

                    @error('password')
                        <div class="login-error-message">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <button type="submit" class="premium-login-btn">

                    <span>Confirm Password</span>

                    <i data-lucide="shield-check"></i>

                </button>

                <div class="auth-back-link-wrapper">

                    <a href="{{ url()->previous() }}" class="forgot-password-link">
                        <i data-lucide="arrow-left"></i>
                        <span>Go Back</span>
                    </a>

                </div>

            </form>

            <div class="auth-security-note">
                <i data-lucide="shield-check"></i>
                <span>Your password is securely verified before access is granted.</span>
            </div>

        </div>

    </section>

@endsection

@push('auth-styles')
    <link rel="stylesheet" href="{{ asset('css/frontend/auth/recovery/auth_recovery_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/auth/recovery/confirm_password.css') }}">
@endpush
