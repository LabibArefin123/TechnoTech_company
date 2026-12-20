
@extends('frontend.layouts.shared')

@section('title', 'Reset Password | TechnoTech Engineering Ltd')

@section('auth-page-class', 'architect-login-page auth-recovery-page auth-reset-page')

@section('auth-right-panel')

    <section class="login-panel auth-recovery-panel">

        <div class="login-panel-inner">

            <div class="auth-form-icon">
                <i data-lucide="key-round"></i>
            </div>

            <div class="login-heading">

                <span class="login-overline">ACCOUNT SECURITY</span>

                <h2>
                    Create a <span>new password.</span>
                </h2>

                <p>
                    Choose a strong password to protect your account.
                </p>

            </div>

            <div class="auth-information-message">
                <i data-lucide="shield-check"></i>

                <p>
                    Enter your registered email address and create
                    a new password to complete your account recovery.
                </p>
            </div>

            <form method="POST" action="{{ route('password.store') }}" class="auth-recovery-form">

                @csrf

                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                {{-- EMAIL --}}
                <div class="login-field">

                    <label for="email">Email Address</label>

                    <div class="login-input-wrapper">

                        <i data-lucide="mail"></i>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $request->email) }}"
                            placeholder="Enter your registered email"
                            autocomplete="email"
                            required
                            autofocus
                        >

                    </div>

                    @error('email')
                        <div class="login-error-message">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- NEW PASSWORD --}}
                <div class="login-field">

                    <label for="password">New Password</label>

                    <div class="login-input-wrapper">

                        <i data-lucide="lock"></i>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Create a new password"
                            autocomplete="new-password"
                            required
                        >

                    </div>

                    @error('password')
                        <div class="login-error-message">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- CONFIRM PASSWORD --}}
                <div class="login-field">

                    <label for="password_confirmation">Confirm New Password</label>

                    <div class="login-input-wrapper">

                        <i data-lucide="lock-keyhole"></i>

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Re-enter your new password"
                            autocomplete="new-password"
                            required
                        >

                    </div>

                    @error('password_confirmation')
                        <div class="login-error-message">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <button type="submit" class="premium-login-btn">

                    <span>Reset Password</span>

                    <i data-lucide="arrow-right"></i>

                </button>

                <div class="auth-back-link-wrapper">

                    <a href="{{ route('login') }}" class="forgot-password-link">
                        <i data-lucide="arrow-left"></i>
                        <span>Back to Login</span>
                    </a>

                </div>

            </form>

            <div class="auth-security-note">
                <i data-lucide="shield-check"></i>
                <span>Choose a strong password that you haven't used before.</span>
            </div>

        </div>

    </section>

@endsection

@push('auth-styles')
    <link rel="stylesheet" href="{{ asset('css/frontend/auth/recovery/auth_recovery_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/auth/recovery/reset_password.css') }}">
@endpush
