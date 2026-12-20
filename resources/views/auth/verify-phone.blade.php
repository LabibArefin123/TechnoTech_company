
@extends('frontend.layouts.shared')

@section('title', 'Phone Verification | TechnoTech Engineering Ltd')

@section('auth-page-class', 'architect-login-page auth-recovery-page auth-verification-page auth-phone-verification-page')

@section('auth-right-panel')

    <section class="login-panel auth-recovery-panel">

        <div class="login-panel-inner">

            <div class="auth-form-icon">
                <i data-lucide="smartphone"></i>
            </div>

            <div class="login-heading">

                <span class="login-overline">PHONE VERIFICATION</span>

                <h2>
                    Verify your <span>number.</span>
                </h2>

                <p>
                    Secure your account by confirming your mobile
                    phone number with the verification code.
                </p>

            </div>

            <div class="verification-illustration">

                <div class="verification-mail-icon">
                    <i data-lucide="smartphone"></i>
                </div>

                <div class="verification-check-icon">
                    <i data-lucide="shield-check"></i>
                </div>

            </div>

            <div class="auth-information-message">

                <i data-lucide="message-square-text"></i>

                <p>
                    Enter the six-digit verification code sent
                    to your registered phone number to complete
                    your registration.
                </p>

            </div>

            @if (session('message'))

                <div class="verification-info-message">

                    <i data-lucide="info"></i>

                    <span>{{ session('message') }}</span>

                </div>

            @endif

            <form
                method="POST"
                action="{{ route('register.verifyPhone') }}"
                class="auth-recovery-form verification-form"
            >

                @csrf

                <div class="login-field">

                    <label for="verification_code">
                        Six-Digit Verification Code
                    </label>

                    <div class="login-input-wrapper verification-code-wrapper">

                        <i data-lucide="key-round"></i>

                        <input
                            type="text"
                            id="verification_code"
                            name="verification_code"
                            value="{{ old('verification_code') }}"
                            placeholder="000000"
                            inputmode="numeric"
                            autocomplete="one-time-code"
                            maxlength="6"
                            pattern="[0-9]{6}"
                            required
                            autofocus
                        >

                    </div>

                    @error('verification_code')

                        <div class="login-error-message">
                            {{ $message }}
                        </div>

                    @enderror

                </div>

                <button type="submit" class="premium-login-btn">

                    <span>Verify & Complete Registration</span>

                    <i data-lucide="arrow-right"></i>

                </button>

            </form>

            <div class="auth-security-note">

                <i data-lucide="shield-check"></i>

                <span>
                    Your verification code is used to securely
                    confirm your phone number.
                </span>

            </div>

        </div>

    </section>

@endsection

@push('auth-styles')
    <link rel="stylesheet" href="{{ asset('css/frontend/auth/recovery/auth_recovery_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/auth/verification/phone_verification.css') }}">
@endpush
