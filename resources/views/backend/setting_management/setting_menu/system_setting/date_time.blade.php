{{-- resources/views/setting_management/setting/datetime.blade.php --}}
@extends('adminlte::page')

@section('title', 'Date & Time Settings')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/datetime_page/datetime_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/datetime_page/datetime_intro.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/datetime_page/datetime_overview.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/datetime_page/datetime_settings.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/datetime_page/datetime_resp.css') }}">
@stop

@section('content')
    <div class="datetime-page-header">
        <div class="datetime-header-left">
            <div class="datetime-header-icon">
                <i class="fas fa-clock"></i>
            </div>

            <div>
                <h3>Date & Time Settings</h3>
                <p>Manage system timezone, date format, and time preferences.</p>
            </div>
        </div>

        <a href="{{ route('settings.index') }}" class="datetime-back-btn">
            <i class="fas fa-arrow-left"></i>
            <span>Go Back</span>
        </a>
    </div>
    
    <div class="datetime-page">

        {{-- Introduction --}}
        <div class="datetime-intro">

            <div class="datetime-intro-icon">
                <i class="fas fa-clock"></i>
            </div>

            <div class="datetime-intro-content">
                <span class="datetime-eyebrow">SYSTEM PREFERENCES</span>

                <h4>Date & Time Configuration</h4>

                <p>
                    Configure your system timezone, date display format,
                    and time format to maintain consistent scheduling
                    and accurate application timestamps.
                </p>
            </div>

            <div class="datetime-intro-label">
                <i class="fas fa-calendar-alt"></i>
                Regional Settings
            </div>

        </div>

        {{-- Overview Cards --}}
        <div class="row datetime-overview-row">

            <div class="col-lg-4 col-md-6">
                <div class="datetime-overview-card">

                    <div class="datetime-overview-icon datetime-blue">
                        <i class="fas fa-globe-asia"></i>
                    </div>

                    <div>
                        <span>System Timezone</span>
                        <h3>{{ $currentTimezone }}</h3>
                        <small>Currently configured timezone</small>
                    </div>

                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="datetime-overview-card">

                    <div class="datetime-overview-icon datetime-purple">
                        <i class="fas fa-calendar-day"></i>
                    </div>

                    <div>
                        <span>Date Format</span>
                        <h3>{{ $dateFormats[$currentDateFormat] ?? $currentDateFormat }}</h3>
                        <small>{{ $currentDateFormat }}</small>
                    </div>

                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="datetime-overview-card">

                    <div class="datetime-overview-icon datetime-green">
                        <i class="fas fa-stopwatch"></i>
                    </div>

                    <div>
                        <span>Time Format</span>
                        <h3>{{ $timeFormats[$currentTimeFormat] ?? $currentTimeFormat }}</h3>
                        <small>{{ $currentTimeFormat }}</small>
                    </div>

                </div>
            </div>

        </div>

        {{-- Settings Card --}}
        <div class="datetime-settings-card">

            <div class="datetime-settings-header">

                <div>
                    <span class="datetime-eyebrow">REGIONAL CONFIGURATION</span>

                    <h5>Date & Time Preferences</h5>

                    <p>Customize how dates and times are displayed throughout the system.</p>
                </div>

                <div class="datetime-settings-header-icon">
                    <i class="fas fa-sliders-h"></i>
                </div>

            </div>

            <div class="datetime-settings-body">

                {{-- Success Message --}}
                @if (session('success'))
                    <div class="datetime-success-message">
                        <i class="fas fa-check-circle"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                {{-- Validation Errors --}}
                @if ($errors->any())
                    <div class="datetime-error-message">
                        <i class="fas fa-exclamation-circle"></i>

                        <div>
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form action="{{ route('settings.datetime.update') }}" method="POST">
                    @csrf

                    {{-- Timezone --}}
                    <div class="datetime-form-section">

                        <div class="datetime-section-heading">
                            <div class="datetime-section-icon datetime-blue">
                                <i class="fas fa-globe"></i>
                            </div>

                            <div>
                                <h6>System Timezone</h6>
                                <p>Select the timezone used by your application.</p>
                            </div>
                        </div>

                        <div class="datetime-field-group">

                            <label for="timezone">
                                Timezone
                                <span class="datetime-required">*</span>
                            </label>

                            <select name="timezone" id="timezone" class="datetime-select" required>
                                @foreach (timezone_identifiers_list() as $tz)
                                    <option value="{{ $tz }}"
                                        {{ old('timezone', $currentTimezone) == $tz ? 'selected' : '' }}>
                                        {{ $tz }}
                                    </option>
                                @endforeach
                            </select>

                            <small>
                                <i class="fas fa-info-circle"></i>
                                This timezone determines how application timestamps are interpreted.
                            </small>

                        </div>

                    </div>

                    <div class="datetime-section-divider"></div>

                    {{-- Date Format --}}
                    <div class="datetime-form-section">

                        <div class="datetime-section-heading">
                            <div class="datetime-section-icon datetime-purple">
                                <i class="fas fa-calendar-alt"></i>
                            </div>

                            <div>
                                <h6>Date Format</h6>
                                <p>Choose how dates should appear throughout the application.</p>
                            </div>
                        </div>

                        <div class="row datetime-format-options">

                            @foreach ($dateFormats as $format => $preview)
                                <div class="col-md-6">
                                    <label class="datetime-format-option"
                                        for="date_{{ str_replace([' ', ',', '-'], '_', $format) }}">

                                        <input type="radio" name="date_format"
                                            id="date_{{ str_replace([' ', ',', '-'], '_', $format) }}"
                                            value="{{ $format }}"
                                            {{ old('date_format', $currentDateFormat) == $format ? 'checked' : '' }}
                                            required>

                                        <div class="datetime-format-option-content">

                                            <div class="datetime-format-check">
                                                <i class="fas fa-check"></i>
                                            </div>

                                            <span class="datetime-format-preview">
                                                {{ $preview }}
                                            </span>

                                            <span class="datetime-format-code">
                                                {{ $format }}
                                            </span>

                                        </div>

                                    </label>
                                </div>
                            @endforeach

                        </div>

                    </div>

                    <div class="datetime-section-divider"></div>

                    {{-- Time Format --}}
                    <div class="datetime-form-section">

                        <div class="datetime-section-heading">
                            <div class="datetime-section-icon datetime-green">
                                <i class="fas fa-clock"></i>
                            </div>

                            <div>
                                <h6>Time Format</h6>
                                <p>Choose your preferred time display style.</p>
                            </div>
                        </div>

                        <div class="row datetime-format-options">

                            @foreach ($timeFormats as $format => $preview)
                                <div class="col-md-6">

                                    <label class="datetime-format-option"
                                        for="time_{{ str_replace([' ', ':'], '_', $format) }}">

                                        <input type="radio" name="time_format"
                                            id="time_{{ str_replace([' ', ':'], '_', $format) }}"
                                            value="{{ $format }}"
                                            {{ old('time_format', $currentTimeFormat) == $format ? 'checked' : '' }}
                                            required>

                                        <div class="datetime-format-option-content">

                                            <div class="datetime-format-check">
                                                <i class="fas fa-check"></i>
                                            </div>

                                            <span class="datetime-format-preview">
                                                {{ $preview }}
                                            </span>

                                            <span class="datetime-format-code">
                                                {{ $format === 'h:i A' ? '12-Hour Format' : '24-Hour Format' }}
                                            </span>

                                        </div>

                                    </label>

                                </div>
                            @endforeach

                        </div>

                    </div>

                    {{-- Notice --}}
                    <div class="datetime-notice">

                        <div class="datetime-notice-icon">
                            <i class="fas fa-info-circle"></i>
                        </div>

                        <div>
                            <h6>Important Configuration Notice</h6>

                            <p>
                                Your selected timezone, date format, and time format
                                will be used throughout the application after saving.
                                Make sure your application views and backend date
                                formatting logic use these settings correctly.
                            </p>
                        </div>

                    </div>

                    {{-- Footer --}}
                    <div class="datetime-form-footer">

                        <div class="datetime-footer-info">
                            <i class="fas fa-shield-alt"></i>
                            Your regional preferences will be saved securely.
                        </div>

                        <button type="submit" class="datetime-save-btn">
                            <i class="fas fa-save"></i>
                            Save Changes
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

@stop
