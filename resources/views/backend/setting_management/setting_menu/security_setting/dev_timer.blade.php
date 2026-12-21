@extends('adminlte::page')

@section('title', 'Developer Mode Timer')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/dev_timer/dev_timer_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/dev_timer/dev_timer_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/dev_timer/dev_timer_card.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/dev_timer/dev_timer_controls.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/dev_timer/dev_timer_unlock.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/dev_timer/dev_timer_resp.css') }}">
@stop

@section('content')

    <div class="dev-timer-page">

        {{-- Header --}}
        <div class="dev-timer-header">
            <div class="dev-timer-header-content">
                <div class="dev-timer-header-icon">
                    <i class="fas fa-user-shield"></i>
                </div>

                <div>
                    <span class="dev-timer-eyebrow">SECURITY CONFIGURATION</span>
                    <h3>Developer Mode Timer</h3>
                    <p>
                        Configure how long developer access remains available
                        after successful authentication.
                    </p>
                </div>
            </div>

            <a href="{{ route('settings.index') }}" class="dev-timer-back-btn">
                <i class="fas fa-arrow-left"></i>
                Back to Settings
            </a>
        </div>

        <div class="dev-timer-content">

            {{-- Notifications --}}
            @if (session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle mr-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Please review the following:</strong>

                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Introduction --}}
            <div class="dev-timer-intro-card">

                <div class="dev-timer-intro-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>

                <div class="dev-timer-intro-content">
                    <span>ACCESS CONTROL</span>

                    <h4>Control Developer Access Duration</h4>

                    <p>
                        Developer mode temporarily enables access to the
                        protected login page. Once the configured duration
                        expires, access is automatically disabled.
                    </p>
                </div>

                <div class="dev-timer-intro-decoration">
                    <i class="fas fa-clock"></i>
                </div>

            </div>

            {{-- Developer Access Verification --}}
            @if (!$timerSettingsUnlocked)
                <div class="dev-timer-unlock-card">

                    <div class="dev-timer-unlock-icon">
                        <i class="fas fa-lock"></i>
                    </div>

                    <div class="dev-timer-unlock-content">
                        <span class="dev-timer-unlock-label">RESTRICTED CONFIGURATION</span>

                        <h4>Unlock Developer Settings</h4>

                        <p>
                            Enter your developer access key to manage the
                            developer session duration.
                        </p>

                        <form id="developerTimerUnlockForm">

                            @csrf

                            <div class="dev-timer-unlock-input">
                                <i class="fas fa-key"></i>

                                <input type="password" id="developerTimerUnlockKey" name="unlock_key"
                                    placeholder="Enter developer access key" autocomplete="off" required>

                                <button type="button" id="toggleDeveloperTimerKey">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>

                            <small id="developerTimerUnlockError"></small>

                            <button type="submit" class="dev-timer-unlock-btn">
                                <i class="fas fa-unlock-alt"></i>
                                Verify & Unlock Settings
                            </button>

                        </form>
                    </div>

                </div>
            @endif

            @if ($timerSettingsUnlocked)
                <div class="dev-timer-grid">
                    {{-- Main Settings --}}
                    <div class="dev-timer-card">
                        <div class="dev-timer-card-header">
                            <div class="dev-timer-card-icon">
                                <i class="fas fa-hourglass-half"></i>
                            </div>

                            <div>
                                <h4>Access Duration</h4>
                                <p>Set the developer mode expiration time.</p>
                            </div>
                        </div>

                        <div class="dev-timer-card-body">
                            <form action="{{ route('settings.dev_timer.update') }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="dev-timer-current">
                                    <div>
                                        <span>Current Duration</span>

                                        <h3>
                                            {{ $timerLimit >= 60 ? floor($timerLimit / 60) . ' hour(s)' : $timerLimit . ' minutes' }}
                                        </h3>
                                    </div>

                                    <div class="dev-timer-current-icon">
                                        <i class="fas fa-stopwatch"></i>
                                    </div>
                                </div>

                                <div class="dev-timer-form-group">
                                    <label for="timer_limit">
                                        Developer Access Duration
                                        <span>*</span>
                                    </label>

                                    <div class="dev-timer-input-wrapper">
                                        <i class="fas fa-clock"></i>
                                        <select name="timer_limit" id="timer_limit"
                                            class="form-control @error('timer_limit') is-invalid @enderror" required>

                                            @foreach ([15, 30, 60, 120, 180, 240, 360, 480] as $minutes)
                                                <option value="{{ $minutes }}"
                                                    {{ (int) old('timer_limit', $timerLimit) === $minutes ? 'selected' : '' }}>
                                                    {{ $minutes < 60 ? $minutes . ' Minutes' : $minutes / 60 . ' Hours' }}
                                                </option>
                                            @endforeach

                                        </select>
                                    </div>

                                    @error('timer_limit')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror

                                    <small class="dev-timer-help">
                                        Choose between 15 minutes and 8 hours.
                                    </small>
                                </div>

                                <div class="dev-timer-notice">
                                    <i class="fas fa-info-circle"></i>

                                    <p>
                                        The timer begins after a successful
                                        developer unlock. Expired sessions will
                                        no longer be able to access the protected
                                        login page.
                                    </p>
                                </div>

                                <div class="dev-timer-actions">
                                    <a href="{{ route('settings.index') }}" class="dev-timer-cancel-btn">
                                        Cancel
                                    </a>

                                    <button type="submit" class="dev-timer-save-btn">
                                        <i class="fas fa-save"></i>
                                        Save Configuration
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- Security Information --}}
                    <div class="dev-timer-card dev-timer-security-card">
                        <div class="dev-timer-card-header">
                            <div class="dev-timer-card-icon security">
                                <i class="fas fa-lock"></i>
                            </div>

                            <div>
                                <h4>Security Information</h4>
                                <p>Developer access protection.</p>
                            </div>
                        </div>

                        <div class="dev-timer-security-list">
                            <div class="dev-timer-security-item">
                                <div class="security-item-icon">
                                    <i class="fas fa-key"></i>
                                </div>

                                <div>
                                    <strong>Secret Key Required</strong>
                                    <p>
                                        Developer access requires the configured
                                        secret key.
                                    </p>
                                </div>
                            </div>

                            <div class="dev-timer-security-item">
                                <div class="security-item-icon">
                                    <i class="fas fa-shield-alt"></i>
                                </div>

                                <div>
                                    <strong>Attempt Protection</strong>
                                    <p>
                                        Unlock attempts are rate-limited to reduce
                                        unauthorized access attempts.
                                    </p>
                                </div>
                            </div>

                            <div class="dev-timer-security-item">
                                <div class="security-item-icon">
                                    <i class="fas fa-hourglass-end"></i>
                                </div>

                                <div>
                                    <strong>Automatic Expiration</strong>
                                    <p>
                                        Developer access expires when the
                                        configured duration is reached.
                                    </p>
                                </div>
                            </div>

                            <div class="dev-timer-security-item">
                                <div class="security-item-icon">
                                    <i class="fas fa-user-shield"></i>
                                </div>

                                <div>
                                    <strong>Dedicated Developer Account</strong>
                                    <p>
                                        The timer is managed through the configured
                                        developer account.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@stop
@push('js')
    <script>
        window.developerTimerUnlockUrl =
            @json(route('settings.dev_timer.verify'));
    </script>

    <script src="{{ asset('js/backend/developer_timer/dev_timer_unlock.js') }}"></script>
@endpush
