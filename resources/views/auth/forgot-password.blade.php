
@extends('frontend.layouts.shared')

@section('title', 'Forgot Password | TechnoTech Engineering Ltd')

@section('auth-page-class', 'architect-login-page auth-recovery-page auth-forgot-page')

@section('auth-right-panel')

    <section class="login-panel auth-recovery-panel">

        <div class="login-panel-inner">

            <div class="auth-form-icon">
                <i data-lucide="mail-search"></i>
            </div>

            <div class="login-heading">

                <span class="login-overline">ACCOUNT RECOVERY</span>

                <h2>
                    Forgot your <span>password?</span>
                </h2>

                <p>
                    Don't worry. Enter your registered email address
                    and we'll send you a secure password reset link.
                </p>

            </div>

            @if (session('status'))
                <div class="login-notification warning auth-status-message">
                    <i data-lucide="info"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="auth-recovery-form">

                @csrf

                <div class="login-field">

                    <label for="email">Email Address</label>

                    <div class="login-input-wrapper">

                        <i data-lucide="mail"></i>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Enter your email address"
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

                <button type="submit" class="premium-login-btn">

                    <span>Send Reset Link</span>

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
                <span>Your account recovery is protected with secure verification.</span>
            </div>

        </div>

    </section>

@endsection

@push('auth-styles')
    <link rel="stylesheet" href="{{ asset('css/frontend/auth_part/recovery_part/auth_recovery_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/auth_part/recovery_part/forgot_password.css') }}">
@endpush
