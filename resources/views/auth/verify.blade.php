
@extends('frontend.layouts.shared')

@section('title', 'Verify Email | TechnoTech Engineering Ltd')

@section('auth-page-class', 'architect-login-page auth-recovery-page auth-verification-page auth-email-verification-page')

@section('auth-right-panel')

    <section class="login-panel auth-recovery-panel">

        <div class="login-panel-inner">

            <div class="auth-form-icon">
                <i data-lucide="mail-check"></i>
            </div>

            <div class="login-heading">

                <span class="login-overline">EMAIL VERIFICATION</span>

                <h2>
                    Verify your <span>email.</span>
                </h2>

                <p>
                    One final step to activate your account and get started
                    with TechnoTech Engineering Ltd.
                </p>

            </div>

            <div class="verification-illustration">
                <div class="verification-mail-icon">
                    <i data-lucide="mail"></i>
                </div>

                <div class="verification-check-icon">
                    <i data-lucide="check"></i>
                </div>
            </div>

            <div class="auth-information-message">

                <i data-lucide="info"></i>

                <p>
                    Thanks for signing up! Before getting started,
                    please verify your email address by clicking
                    the verification link we sent to your inbox.
                </p>

            </div>

            {{-- Successful resend notification --}}
            @if (session('status') === 'verification-link-sent')
                <div class="verification-success-message">

                    <i data-lucide="check-circle"></i>

                    <div>
                        <strong>Verification email sent!</strong>

                        <p>
                            A new verification link has been sent
                            to your registered email address.
                        </p>
                    </div>

                </div>
            @endif

            @if (session('resent'))
                <div class="verification-success-message">

                    <i data-lucide="check-circle"></i>

                    <div>
                        <strong>Verification email sent!</strong>

                        <p>
                            A fresh verification link has been sent
                            to your email address.
                        </p>
                    </div>

                </div>
            @endif

            {{-- Resend Verification --}}
            <form
                method="POST"
                action="{{ route('verification.send') }}"
                class="auth-recovery-form verification-form"
            >

                @csrf

                <button type="submit" class="premium-login-btn">

                    <span>Resend Verification Email</span>

                    <i data-lucide="send"></i>

                </button>

            </form>

            {{-- Logout --}}
            <form method="POST" action="{{ route('logout') }}" class="verification-logout-form">

                @csrf

                <button type="submit" class="verification-logout-btn">

                    <i data-lucide="log-out"></i>

                    <span>Log Out</span>

                </button>

            </form>

            <div class="auth-security-note">

                <i data-lucide="shield-check"></i>

                <span>
                    Email verification helps protect your account
                    and secure your access.
                </span>

            </div>

        </div>

    </section>

@endsection

@push('auth-styles')
    <link rel="stylesheet" href="{{ asset('css/frontend/auth_part/recovery_part/auth_recovery_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/auth_part/verification_part/email_verification.css') }}">
@endpush
