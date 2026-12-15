@extends('adminlte::page')

@section('title', 'Debugbar Settings')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/debug_page/debug_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/debug_page/debug_intro.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/debug_page/debug_overview.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/debug_page/debug_settings.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/debug_page/debug_resp.css') }}">
@stop

@section('content')
    <div class="debugbar-page-header">
        <div class="debugbar-header-left">
            <div class="debugbar-header-icon">
                <i class="fas fa-bug"></i>
            </div>

            <div>
                <h3>Debugbar Settings</h3>
                <p>Configure application debugging and performance monitoring tools.</p>
            </div>
        </div>

        <a href="{{ route('settings.index') }}" class="debugbar-back-btn">
            <i class="fas fa-arrow-left"></i>
            <span>Go Back</span>
        </a>
    </div>

    <div class="debugbar-page">
        {{-- Introduction --}}
        <div class="debugbar-intro">
            <div class="debugbar-intro-icon">
                <i class="fas fa-bug"></i>
            </div>

            <div class="debugbar-intro-content">
                <span class="debugbar-eyebrow">DEVELOPER TOOLS</span>
                <h4>Laravel Debugbar Configuration</h4>
                <p>
                    Control the Laravel Debugbar to inspect application queries,
                    logs, requests, and performance information.
                </p>
            </div>

            <div class="debugbar-intro-label">
                <i class="fas fa-tools"></i>
                System Configuration
            </div>
        </div>

        {{-- Overview --}}
        <div class="row debugbar-overview-row">
            <div class="col-lg-4 col-md-6">
                <div class="debugbar-overview-card">
                    <div class="debugbar-overview-icon debugbar-blue">
                        <i class="fas fa-bug"></i>
                    </div>

                    <div>
                        <span>Debugbar Status</span>
                        <h3>{{ $user->is_debugbar ? 'Enabled' : 'Disabled' }}</h3>
                        <small>Current configuration</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="debugbar-overview-card">
                    <div class="debugbar-overview-icon debugbar-purple">
                        <i class="fas fa-database"></i>
                    </div>

                    <div>
                        <span>Query Monitoring</span>
                        <h3>Available</h3>
                        <small>Database query inspection</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="debugbar-overview-card">
                    <div class="debugbar-overview-icon debugbar-orange">
                        <i class="fas fa-chart-line"></i>
                    </div>

                    <div>
                        <span>Performance Tools</span>
                        <h3>Debug Tools</h3>
                        <small>Application diagnostics</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Main Settings --}}
        <div class="debugbar-settings-card">
            <div class="debugbar-settings-header">
                <div>
                    <span class="debugbar-eyebrow">CONFIGURATION</span>
                    <h5>Debugbar Settings</h5>
                    <p>Manage your Laravel Debugbar availability.</p>
                </div>

                <div class="debugbar-settings-header-icon">
                    <i class="fas fa-sliders-h"></i>
                </div>
            </div>

            <div class="debugbar-settings-body">
                <form action="{{ route('settings.debugbar.update') }}" method="POST">
                    @csrf
                    {{-- Debugbar Toggle --}}
                    <div class="debugbar-toggle-panel">
                        <div class="debugbar-toggle-left">
                            <div class="debugbar-toggle-icon">
                                <i class="fas fa-code"></i>
                            </div>

                            <div class="debugbar-toggle-content">
                                <h6>Laravel Debugbar</h6>

                                <p>
                                    Enable or disable the Debugbar toolbar
                                    for application debugging and monitoring.
                                </p>

                                <span
                                    class="debugbar-current-status {{ $user->is_debugbar ? 'status-enabled' : 'status-disabled' }}">
                                    <span class="status-indicator"></span>

                                    {{ $user->is_debugbar ? 'Currently Enabled' : 'Currently Disabled' }}
                                </span>
                            </div>
                        </div>

                        <div class="debugbar-switch-wrapper">
                            <label class="debugbar-switch" for="is_debugbar">
                                <input type="checkbox" id="is_debugbar" name="is_debugbar" value="1"
                                    {{ $user->is_debugbar ? 'checked' : '' }}>

                                <span class="debugbar-switch-slider"></span>
                            </label>

                            <small>
                                {{ $user->is_debugbar ? 'ON' : 'OFF' }}
                            </small>
                        </div>
                    </div>

                    {{-- Features --}}
                    <div class="debugbar-features">
                        <div class="debugbar-feature-heading">
                            <h6>Available Debugging Features</h6>
                            <span>Laravel Debugbar tools</span>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="debugbar-feature-item">
                                    <div class="debugbar-feature-icon">
                                        <i class="fas fa-database"></i>
                                    </div>

                                    <div>
                                        <h6>Database Queries</h6>
                                        <p>Inspect executed database queries.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="debugbar-feature-item">
                                    <div class="debugbar-feature-icon">
                                        <i class="fas fa-terminal"></i>
                                    </div>

                                    <div>
                                        <h6>Application Logs</h6>
                                        <p>Review application debugging logs.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="debugbar-feature-item">
                                    <div class="debugbar-feature-icon">
                                        <i class="fas fa-tachometer-alt"></i>
                                    </div>

                                    <div>
                                        <h6>Performance Data</h6>
                                        <p>Monitor request execution details.</p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- Security Notice --}}
                    <div class="debugbar-notice">
                        <div class="debugbar-notice-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>

                        <div>
                            <h6>Development Environment Notice</h6>

                            <p>
                                Laravel Debugbar may expose sensitive information,
                                including database queries, request details, and
                                application data. Avoid enabling it in production
                                environments accessible to regular users.
                            </p>
                        </div>
                    </div>

                    {{-- Footer --}}
                    <div class="debugbar-form-footer">
                        <div class="debugbar-footer-info">
                            <i class="fas fa-info-circle"></i>
                            Changes will be saved to your account settings.
                        </div>

                        <button type="submit" class="debugbar-save-btn">
                            <i class="fas fa-save"></i>
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop