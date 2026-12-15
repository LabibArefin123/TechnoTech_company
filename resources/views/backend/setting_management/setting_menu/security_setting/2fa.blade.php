@extends('adminlte::page')

@section('title', 'Two-Factor Authentication')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/2fa_page/twofa_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/2fa_page/twofa_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/2fa_page/twofa_security.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/2fa_page/twofa_forms.css') }}">
@stop

@section('content')
    <div class="twofa-page-header">

        <div class="twofa-header-left">
            <div class="twofa-breadcrumb">
                <span>Workspace</span>
                <i class="fas fa-chevron-right"></i>
                <span>Settings</span>
                <i class="fas fa-chevron-right"></i>
                <strong>Two-Factor Authentication</strong>
            </div>

            <div class="twofa-title-area">
                <div class="twofa-title-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>

                <div>
                    <h3>Two-Factor Authentication</h3>
                    <p>Protect your account with an additional security layer.</p>
                </div>
            </div>
        </div>

        <div class="twofa-header-right">
            <span class="twofa-secure-badge">
                <i class="fas fa-lock"></i>
                Account Security
            </span>

            <a href="{{ route('settings.index') }}" class="twofa-back-btn">
                <i class="fas fa-arrow-left"></i>
                Back to Settings
            </a>
        </div>

    </div>
    @php
        $twoFactorVerified = is_null($user->two_factor_code);
        $twoFactorEnabled = (bool) $user->two_factor_enabled;
        $verificationPending = $twoFactorEnabled && !$twoFactorVerified;
    @endphp

    <div class="twofa-page">

        {{-- Security Overview --}}
        <div class="twofa-overview">

            <div class="twofa-overview-card">
                <div class="twofa-overview-icon twofa-icon-blue">
                    <i class="fas fa-user-shield"></i>
                </div>

                <div>
                    <span>Security Feature</span>
                    <h4>Two-Factor Auth</h4>
                    <small>Additional account protection</small>
                </div>
            </div>

            <div class="twofa-overview-card">
                <div class="twofa-overview-icon {{ $twoFactorEnabled ? 'twofa-icon-green' : 'twofa-icon-orange' }}">
                    <i class="fas {{ $twoFactorEnabled ? 'fa-check-circle' : 'fa-exclamation-circle' }}"></i>
                </div>

                <div>
                    <span>Authentication Status</span>
                    <h4>{{ $twoFactorEnabled ? 'Enabled' : 'Disabled' }}</h4>
                    <small>{{ $twoFactorEnabled ? 'Security feature activated' : 'Additional protection inactive' }}</small>
                </div>
            </div>

            <div class="twofa-overview-card">
                <div class="twofa-overview-icon {{ $twoFactorVerified ? 'twofa-icon-green' : 'twofa-icon-orange' }}">
                    <i class="fas {{ $twoFactorVerified ? 'fa-shield-check' : 'fa-clock' }}"></i>
                </div>

                <div>
                    <span>Verification Status</span>
                    <h4>{{ $twoFactorVerified ? 'Verified' : 'Pending' }}</h4>
                    <small>{{ $twoFactorVerified ? 'No pending verification' : 'Verification required' }}</small>
                </div>
            </div>

            <div class="twofa-overview-card">
                <div class="twofa-overview-icon twofa-icon-purple">
                    <i class="fas fa-envelope"></i>
                </div>

                <div>
                    <span>Verification Method</span>
                    <h4>Email Code</h4>
                    <small>One-time verification code</small>
                </div>
            </div>

        </div>

        {{-- Main Security Card --}}
        <div class="twofa-main-card">

            <div class="twofa-card-header">
                <div class="twofa-card-heading">
                    <div class="twofa-card-heading-icon">
                        <i class="fas fa-fingerprint"></i>
                    </div>

                    <div>
                        <h5>Account Authentication Settings</h5>
                        <p>Manage your additional account security.</p>
                    </div>
                </div>

                <span class="twofa-header-status {{ $twoFactorEnabled ? 'status-enabled' : 'status-disabled' }}">
                    <span></span>
                    {{ $twoFactorEnabled ? 'Enabled' : 'Disabled' }}
                </span>
            </div>

            <div class="twofa-card-body">

                {{-- Flash Messages --}}
                @if (session('success'))
                    <div class="twofa-alert twofa-alert-success">
                        <i class="fas fa-check-circle"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="twofa-alert twofa-alert-danger">
                        <i class="fas fa-exclamation-circle"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="twofa-alert twofa-alert-danger">
                        <i class="fas fa-exclamation-circle"></i>
                        <div>
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Enable / Disable --}}
                <div class="twofa-setting-panel">

                    <div class="twofa-setting-information">
                        <div class="twofa-setting-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>

                        <div>
                            <h6>Two-Factor Authentication (2FA)</h6>

                            <p>
                                Require an additional verification code to protect
                                your account from unauthorized access.
                            </p>

                            <span class="twofa-setting-hint">
                                <i class="fas fa-info-circle"></i>
                                You may need to verify your account after enabling this feature.
                            </span>
                        </div>
                    </div>

                    <div class="twofa-setting-control">
                        <form action="{{ route('settings.toggle2fa') }}" method="POST">
                            @csrf
                            <label class="twofa-switch-label" for="twoFactorSwitch">
                                <span>{{ $twoFactorEnabled ? 'Active' : 'Inactive' }}</span>

                                <span class="twofa-switch">
                                    <input type="checkbox" id="twoFactorSwitch" name="two_factor_enabled" value="1"
                                        {{ $twoFactorEnabled ? 'checked' : '' }} @disabled($verificationPending)>
                                    <span class="twofa-switch-slider"></span>
                                </span>
                            </label>

                            @unless ($verificationPending)
                                <button type="submit" class="twofa-save-btn">
                                    <i class="fas fa-save"></i>
                                    Update Security Settings
                                </button>
                            @endunless
                        </form>
                    </div>
                </div>

                {{-- Verification Pending --}}
                @if ($verificationPending)
                    <div class="twofa-verification-panel">

                        <div class="twofa-verification-header">
                            <div class="twofa-verification-icon">
                                <i class="fas fa-envelope-open-text"></i>
                            </div>

                            <div>
                                <h6>Verify Your Account</h6>
                                <p>Enter the six-digit verification code sent to your email.</p>
                            </div>

                            <span class="twofa-pending-badge">Pending Verification</span>
                        </div>

                        <form action="{{ route('settings.2fa.verify') }}" method="POST" class="twofa-verify-form">
                            @csrf

                            <div class="twofa-code-group">
                                <label for="twoFactorCode">Verification Code</label>

                                <input type="text" id="twoFactorCode" name="code" class="form-control"
                                    placeholder="Enter 6-digit code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6"
                                    autocomplete="one-time-code" required>
                            </div>

                            <button type="submit" class="twofa-verify-btn">
                                <i class="fas fa-check-circle"></i>
                                Verify Code
                            </button>
                        </form>

                        <div class="twofa-resend-section">

                            <div>
                                <i class="fas fa-info-circle"></i>
                                Didn't receive your verification code?
                            </div>

                            <form action="{{ route('settings.2fa.resend') }}" method="POST">
                                @csrf

                                <button type="submit" class="twofa-resend-btn">
                                    <i class="fas fa-redo-alt"></i>
                                    Resend Code
                                </button>
                            </form>

                        </div>

                    </div>
                @elseif ($twoFactorEnabled && $twoFactorVerified)
                    {{-- Verified --}}
                    <div class="twofa-success-panel">
                        <div class="twofa-success-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>

                        <div>
                            <h6>Your Account Is Protected</h6>
                            <p>
                                Two-factor authentication is enabled and your
                                account verification is complete.
                            </p>
                        </div>

                        <span class="twofa-verified-badge">
                            <i class="fas fa-check-circle"></i>
                            Verified
                        </span>
                    </div>
                @else
                    {{-- Disabled --}}
                    <div class="twofa-disabled-panel">
                        <div class="twofa-disabled-icon">
                            <i class="fas fa-lock-open"></i>
                        </div>

                        <div>
                            <h6>Additional Protection Is Disabled</h6>
                            <p>
                                Enable two-factor authentication to add another
                                layer of security to your account.
                            </p>
                        </div>
                    </div>
                @endif

                {{-- Admin Information --}}
                @role('admin')
                    <div class="twofa-admin-section">

                        <div class="twofa-admin-heading">
                            <div>
                                <i class="fas fa-user-cog"></i>
                                Administrative Verification Information
                            </div>

                            <span>Admin Only</span>
                        </div>

                        <div class="twofa-admin-grid">

                            <div class="twofa-admin-item">
                                <span>Verification Code</span>
                                <strong>
                                    {{ $user->two_factor_code ?? 'N/A' }}
                                </strong>
                            </div>

                            <div class="twofa-admin-item">
                                <span>Code Expiration</span>
                                <strong>
                                    {{ $user->two_factor_expires_at
                                        ? \Carbon\Carbon::parse($user->two_factor_expires_at)->format('d F Y, h:i A')
                                        : 'N/A' }}
                                </strong>
                            </div>

                            <div class="twofa-admin-item">
                                <span>Authentication</span>
                                <strong>{{ $twoFactorEnabled ? 'Enabled' : 'Disabled' }}</strong>
                            </div>

                            <div class="twofa-admin-item">
                                <span>Verification</span>
                                <strong>{{ $twoFactorVerified ? 'Completed' : 'Pending' }}</strong>
                            </div>

                        </div>
                    </div>
                @endrole

            </div>

            <div class="twofa-card-footer">
                <div>
                    <i class="fas fa-shield-alt"></i>
                    Keep your account credentials and verification codes private.
                </div>

                <span>Account Security Center</span>
            </div>

        </div>

    </div>

@stop
