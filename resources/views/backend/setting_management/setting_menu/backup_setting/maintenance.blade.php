@extends('adminlte::page')

@section('title', 'Maintenance Control Center')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/maintenance_page/maintenance_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/maintenance_page/maintenance_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/maintenance_page/maintenance_status.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/maintenance_page/maintenance_form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/maintenance_page/maintenance_preview.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/maintenance_page/maintenance_resp.css') }}">
@stop

@section('content')
    <div class="maintenance-page">
        <div class="maintenance-page-header">
            <div class="maintenance-header-left">
                <div class="maintenance-breadcrumb">
                    <span>Workspace</span>
                    <i class="fas fa-chevron-right"></i>
                    <span>Settings</span>
                    <i class="fas fa-chevron-right"></i>
                    <strong>Maintenance Mode</strong>
                </div>

                <div class="maintenance-title-area">
                    <div class="maintenance-title-icon">
                        <i class="fas fa-tools"></i>
                    </div>

                    <div>
                        <h3>Maintenance Control Center</h3>
                        <p>Manage website availability and maintenance announcements.</p>
                    </div>
                </div>
            </div>

            <div class="maintenance-header-actions">
                <span class="maintenance-header-badge">
                    <i class="fas fa-sliders-h"></i>
                    System Operations
                </span>

                <a href="{{ route('settings.index') }}" class="maintenance-back-btn">
                    <i class="fas fa-arrow-left"></i>
                    Back to Settings
                </a>
            </div>
        </div>

        <div class="maintenance-hero {{ $maintenanceEnabled ? 'maintenance-hero-active' : 'maintenance-hero-live' }}">
            <div class="maintenance-hero-content">
                <div class="maintenance-hero-eyebrow">
                    <span class="maintenance-status-pulse"></span>
                    WEBSITE AVAILABILITY
                </div>

                <h2>
                    {{ $maintenanceEnabled ? 'Maintenance Mode Is Active' : 'Your Website Is Live' }}
                </h2>

                <p>
                    {{ $maintenanceEnabled
                        ? 'Your website is currently in maintenance mode. Visitors may see the maintenance announcement while updates are being performed.'
                        : 'Your website is currently accessible. You can activate maintenance mode whenever you need to perform updates or system operations.' }}
                </p>

                <div class="maintenance-hero-meta">
                    <span>
                        <i class="fas fa-globe"></i>
                        Website Status
                    </span>

                    <span class="maintenance-hero-status">
                        {{ $maintenanceEnabled ? 'Under Maintenance' : 'Publicly Accessible' }}
                    </span>
                </div>
            </div>

            <div class="maintenance-hero-visual">
                <div class="maintenance-visual-orbit maintenance-orbit-one"></div>
                <div class="maintenance-visual-orbit maintenance-orbit-two"></div>
                <div class="maintenance-visual-center">
                    <i class="fas {{ $maintenanceEnabled ? 'fa-tools' : 'fa-globe' }}"></i>
                </div>

                <span class="maintenance-visual-node node-one">
                    <i class="fas fa-cog"></i>
                </span>

                <span class="maintenance-visual-node node-two">
                    <i class="fas fa-shield-alt"></i>
                </span>

                <span class="maintenance-visual-node node-three">
                    <i class="fas fa-server"></i>
                </span>
            </div>
        </div>

        @if (session('success'))
            <div class="maintenance-alert maintenance-alert-success">
                <i class="fas fa-check-circle"></i>
                <div>
                    <strong>Settings Updated</strong>
                    <p>{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="maintenance-alert maintenance-alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                <div>
                    <strong>Operation Failed</strong>
                    <p>{{ session('error') }}</p>
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="maintenance-alert maintenance-alert-danger">
                <i class="fas fa-exclamation-triangle"></i>
                <div>
                    <strong>Please Check Your Input</strong>

                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="maintenance-content-grid">
            {{-- LEFT: SETTINGS --}}
            <div class="maintenance-main-column">

                <div class="maintenance-section-heading">
                    <div>
                        <span>CONTROL PANEL</span>
                        <h4>Maintenance Configuration</h4>
                        <p>Configure your website's maintenance behavior.</p>
                    </div>

                    <div class="maintenance-section-icon">
                        <i class="fas fa-sliders-h"></i>
                    </div>
                </div>

                <form action="{{ route('settings.maintenance.update') }}" method="POST" id="maintenanceSettingsForm">

                    @csrf

                    {{-- Maintenance Toggle --}}
                    <div class="maintenance-control-card">

                        <div class="maintenance-control-header">

                            <div class="maintenance-control-heading">
                                <div class="maintenance-control-icon">
                                    <i class="fas fa-power-off"></i>
                                </div>

                                <div>
                                    <h5>Website Availability</h5>
                                    <p>Control public access to your website.</p>
                                </div>
                            </div>

                            <span class="maintenance-config-label">
                                PRIMARY CONTROL
                            </span>

                        </div>

                        <div class="maintenance-toggle-area">

                            <div class="maintenance-toggle-information">

                                <span class="maintenance-toggle-label">
                                    {{ $maintenanceEnabled ? 'Maintenance Mode Enabled' : 'Maintenance Mode Disabled' }}
                                </span>

                                <p id="maintenanceToggleDescription">
                                    {{ $maintenanceEnabled
                                        ? 'Your website is currently operating in maintenance mode.'
                                        : 'Your website is currently available to visitors.' }}
                                </p>

                            </div>

                            <label class="maintenance-switch" for="maintenanceSwitch">

                                <input type="checkbox" id="maintenanceSwitch" name="is_maintenance" value="1"
                                    {{ $maintenanceEnabled ? 'checked' : '' }}>

                                <span class="maintenance-switch-track">
                                    <span class="maintenance-switch-thumb"></span>
                                </span>

                            </label>

                        </div>

                        <div class="maintenance-current-state">

                            <div class="maintenance-state-indicator">
                                <span
                                    class="maintenance-state-dot {{ $maintenanceEnabled ? 'state-dot-active' : 'state-dot-live' }}"></span>

                                <span id="maintenanceStateText">
                                    {{ $maintenanceEnabled ? 'SYSTEM IN MAINTENANCE' : 'SYSTEM OPERATIONAL' }}
                                </span>
                            </div>

                            <span class="maintenance-state-caption">
                                {{ $maintenanceEnabled ? 'Public access restricted' : 'Public access available' }}
                            </span>

                        </div>

                    </div>

                    {{-- Maintenance Message --}}
                    <div class="maintenance-message-card">

                        <div class="maintenance-card-heading">

                            <div class="maintenance-card-heading-icon">
                                <i class="fas fa-comment-alt"></i>
                            </div>

                            <div>
                                <h5>Maintenance Announcement</h5>
                                <p>Customize the message displayed to website visitors.</p>
                            </div>

                        </div>

                        <div class="maintenance-form-group">

                            <div class="maintenance-label-row">
                                <label for="maintenanceMessage">
                                    Visitor Message
                                    <span class="maintenance-required-mark">*</span>
                                </label>

                                <span class="maintenance-field-hint">
                                    <i class="fas fa-pen"></i>
                                    Customizable
                                </span>
                            </div>

                            <textarea name="maintenance_message" id="maintenanceMessage"
                                class="form-control maintenance-textarea @error('maintenance_message') is-invalid @enderror" rows="5"
                                placeholder="We are currently performing scheduled maintenance. Please check back soon...">{{ old('maintenance_message', $maintenanceMessage) }}</textarea>

                            @error('maintenance_message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <div class="maintenance-input-footer">
                                <span>
                                    <i class="fas fa-info-circle"></i>
                                    This announcement is shown when maintenance mode is enabled.
                                </span>

                                <span id="maintenanceCharCount">0 characters</span>
                            </div>

                        </div>

                    </div>

                    {{-- Save Actions --}}
                    <div class="maintenance-save-panel">

                        <div class="maintenance-save-information">
                            <i class="fas fa-info-circle"></i>

                            <span>
                                Save your changes to update website maintenance settings.
                            </span>
                        </div>

                        <button type="submit" class="maintenance-save-btn">
                            <i class="fas fa-save"></i>
                            Save Maintenance Settings
                        </button>

                    </div>

                </form>

            </div>

            {{-- RIGHT: STATUS & GUIDANCE --}}
            <div class="maintenance-sidebar">

                {{-- Status Card --}}
                <div class="maintenance-status-card">

                    <div class="maintenance-status-card-top">
                        <span>LIVE CONFIGURATION</span>

                        <i class="fas fa-chart-line"></i>
                    </div>

                    <div
                        class="maintenance-status-display {{ $maintenanceEnabled ? 'status-display-active' : 'status-display-live' }}">

                        <div class="maintenance-status-symbol">
                            <i class="fas {{ $maintenanceEnabled ? 'fa-tools' : 'fa-check' }}"></i>
                        </div>

                        <span>WEBSITE STATUS</span>

                        <h4 id="maintenanceSidebarStatus">
                            {{ $maintenanceEnabled ? 'Maintenance' : 'Operational' }}
                        </h4>

                        <p id="maintenanceSidebarDescription">
                            {{ $maintenanceEnabled ? 'Visitors are seeing the maintenance state.' : 'Visitors can access your website.' }}
                        </p>

                    </div>

                    <div class="maintenance-status-details">

                        <div>
                            <span>Maintenance Mode</span>
                            <strong id="maintenanceDetailMode">
                                {{ $maintenanceEnabled ? 'Enabled' : 'Disabled' }}
                            </strong>
                        </div>

                        <div>
                            <span>Announcement</span>
                            <strong>Custom Message</strong>
                        </div>

                        <div>
                            <span>Configuration</span>
                            <strong>Database Stored</strong>
                        </div>

                    </div>

                </div>

                {{-- Guidelines --}}
                <div class="maintenance-guidelines-card">

                    <div class="maintenance-guidelines-heading">
                        <div class="maintenance-guidelines-icon">
                            <i class="fas fa-lightbulb"></i>
                        </div>

                        <div>
                            <h5>Operational Guidelines</h5>
                            <p>Before enabling maintenance</p>
                        </div>
                    </div>

                    <div class="maintenance-guidelines-list">

                        <div class="maintenance-guideline">
                            <span>01</span>
                            <p>Notify your users about planned maintenance.</p>
                        </div>

                        <div class="maintenance-guideline">
                            <span>02</span>
                            <p>Save your important changes before starting.</p>
                        </div>

                        <div class="maintenance-guideline">
                            <span>03</span>
                            <p>Ensure authorized administrators retain access.</p>
                        </div>

                        <div class="maintenance-guideline">
                            <span>04</span>
                            <p>Disable maintenance mode after completing updates.</p>
                        </div>

                    </div>

                </div>

                {{-- Security Notice --}}
                <div class="maintenance-security-note">
                    <div class="maintenance-security-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>

                    <div>
                        <h6>Access Control Reminder</h6>
                        <p>
                            Verify that your maintenance middleware or access
                            control rules allow authorized administrators
                            to continue managing the system.
                        </p>
                    </div>
                </div>

            </div>

        </div>

        {{-- ==========================================
            FOOTER
        =========================================== --}}
        <div class="maintenance-page-footer">

            <span>
                <i class="fas fa-server"></i>
                System Maintenance Center
            </span>

            <span>
                Manage availability. Maintain reliability.
            </span>

        </div>

    </div>

@stop

@section('js')
    <script src="{{ asset('js/backend/setting_management/setting_menu/maintenance_page/maintenance.js') }}"></script>
@stop
