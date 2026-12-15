@extends('adminlte::page')

@section('title', 'Database Backup Center')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/backup_page/backup_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/backup_page/backup_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/backup_page/backup_panel.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/backup_page/backup_resp.css') }}">
@stop

@section('content')
    <div class="backup-page">
        {{-- Page Header --}}
        <div class="backup-page-header">

            <div class="backup-header-content">

                <div class="backup-breadcrumb">
                    <span>Workspace</span>
                    <i class="fas fa-chevron-right"></i>
                    <span>Settings</span>
                    <i class="fas fa-chevron-right"></i>
                    <strong>Database Backup</strong>
                </div>

                <div class="backup-title-area">
                    <div class="backup-title-icon">
                        <i class="fas fa-database"></i>
                        <span class="backup-icon-indicator"></span>
                    </div>

                    <div>
                        <h3>Database Backup Center</h3>
                        <p>Protect your application data with secure database exports.</p>
                    </div>
                </div>
            </div>

            <div class="backup-header-actions">
                <span class="backup-header-badge">
                    <i class="fas fa-shield-alt"></i>
                    Data Protection
                </span>

                <a href="{{ route('settings.index') }}" class="backup-back-btn">
                    <i class="fas fa-arrow-left"></i>
                    Back to Settings
                </a>
            </div>
        </div>

        {{-- Backup Hero --}}
        <div class="backup-hero">
            <div class="backup-hero-content">

                <div class="backup-hero-label">
                    <span class="backup-live-dot"></span>
                    DATABASE MANAGEMENT
                </div>

                <h2>Your Data. Your Control.</h2>

                <p>
                    Create a downloadable copy of your database whenever you need it.
                    Keep your important application data protected and accessible.
                </p>

                <div class="backup-hero-features">
                    <span>
                        <i class="fas fa-check-circle"></i>
                        SQL Export
                    </span>

                    <span>
                        <i class="fas fa-check-circle"></i>
                        Downloadable File
                    </span>

                    <span>
                        <i class="fas fa-check-circle"></i>
                        Timestamped Backup
                    </span>
                </div>
            </div>

            <div class="backup-hero-visual">

                <div class="backup-orbit backup-orbit-one"></div>
                <div class="backup-orbit backup-orbit-two"></div>

                <div class="backup-database-visual">
                    <div class="backup-db-top">
                        <i class="fas fa-database"></i>
                    </div>

                    <div class="backup-db-layer backup-db-layer-one"></div>
                    <div class="backup-db-layer backup-db-layer-two"></div>
                    <div class="backup-db-layer backup-db-layer-three"></div>

                    <span class="backup-db-shield">
                        <i class="fas fa-shield-alt"></i>
                    </span>
                </div>

                <div class="backup-floating-tag backup-tag-top">
                    <i class="fas fa-file-code"></i>
                    SQL EXPORT
                </div>

                <div class="backup-floating-tag backup-tag-bottom">
                    <i class="fas fa-lock"></i>
                    DATA SAFETY
                </div>

            </div>

            <div class="backup-hero-decoration"></div>

        </div>

        {{-- Main Content --}}
        <div class="backup-content-grid">

            {{-- Backup Generation --}}
            <div class="backup-main-column">

                <div class="backup-section-heading">
                    <div>
                        <span class="backup-section-eyebrow">BACKUP OPERATIONS</span>
                        <h4>Generate Database Backup</h4>
                        <p>Export your current database into a downloadable SQL file.</p>
                    </div>

                    <span class="backup-operation-icon">
                        <i class="fas fa-cloud-download-alt"></i>
                    </span>
                </div>

                {{-- Flash Messages --}}
                @if (session('success'))
                    <div class="backup-alert backup-alert-success">
                        <span class="backup-alert-icon">
                            <i class="fas fa-check-circle"></i>
                        </span>

                        <div>
                            <strong>Operation Successful</strong>
                            <p>{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="backup-alert backup-alert-danger">
                        <span class="backup-alert-icon">
                            <i class="fas fa-exclamation-circle"></i>
                        </span>

                        <div>
                            <strong>Backup Operation Failed</strong>
                            <p>{{ session('error') }}</p>
                        </div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="backup-alert backup-alert-danger">
                        <span class="backup-alert-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </span>

                        <div>
                            <strong>Please Check Your Request</strong>

                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="backup-generation-card">
                    <div class="backup-generation-top">
                        <div class="backup-generation-icon">
                            <i class="fas fa-database"></i>
                        </div>

                        <span class="backup-ready-status">
                            <span></span>
                            Ready to Export
                        </span>
                    </div>

                    <h5>Full Database Export</h5>

                    <p class="backup-generation-description">
                        Generate a complete SQL backup of your application's
                        database. The generated file can be downloaded and
                        stored securely for future recovery.
                    </p>

                    <div class="backup-file-preview">
                        <div class="backup-file-icon">
                            <i class="fas fa-file-code"></i>
                        </div>

                        <div class="backup-file-information">
                            <strong>Database Backup File</strong>
                            <span>SQL Database Export (.sql)</span>
                        </div>

                        <span class="backup-file-extension">.SQL</span>

                    </div>

                    <div class="backup-generation-divider"></div>

                    <form action="{{ route('settings.database.backup.download') }}" method="POST"
                        class="backup-download-form">

                        @csrf

                        <button type="submit" class="backup-download-btn">
                            <i class="fas fa-download"></i>
                            <span>Generate & Download Backup</span>
                            <i class="fas fa-arrow-right backup-button-arrow"></i>
                        </button>

                    </form>

                    <div class="backup-generation-note">
                        <i class="fas fa-info-circle"></i>
                        Your backup will be generated when you submit this request.
                    </div>

                </div>

                {{-- File Naming --}}
                <div class="backup-filename-card">

                    <div class="backup-filename-icon">
                        <i class="fas fa-file-signature"></i>
                    </div>

                    <div class="backup-filename-content">

                        <h6>Automatic File Naming</h6>

                        <p>
                            Each generated backup includes a timestamp
                            to make individual exports easier to identify.
                        </p>

                        <div class="backup-filename-code">
                            <i class="fas fa-terminal"></i>
                            <code>your_dbname_backup_YYYY-MM-DD_HH-MM-SS.sql</code>
                        </div>

                    </div>

                </div>

            </div>

            {{-- Sidebar --}}
            <div class="backup-sidebar">

                {{-- Backup Information --}}
                <div class="backup-info-card">

                    <div class="backup-sidebar-heading">
                        <div class="backup-sidebar-heading-icon">
                            <i class="fas fa-clipboard-check"></i>
                        </div>

                        <div>
                            <h5>Export Information</h5>
                            <p>Backup specifications</p>
                        </div>
                    </div>

                    <div class="backup-info-list">

                        <div class="backup-info-item">
                            <span class="backup-info-item-icon">
                                <i class="fas fa-file-code"></i>
                            </span>

                            <div>
                                <span>Export Format</span>
                                <strong>SQL (.sql)</strong>
                            </div>
                        </div>

                        <div class="backup-info-item">
                            <span class="backup-info-item-icon">
                                <i class="fas fa-database"></i>
                            </span>

                            <div>
                                <span>Backup Scope</span>
                                <strong>Full Database</strong>
                            </div>
                        </div>

                        <div class="backup-info-item">
                            <span class="backup-info-item-icon">
                                <i class="fas fa-clock"></i>
                            </span>

                            <div>
                                <span>File Naming</span>
                                <strong>Date & Time Based</strong>
                            </div>
                        </div>

                        <div class="backup-info-item">
                            <span class="backup-info-item-icon">
                                <i class="fas fa-download"></i>
                            </span>

                            <div>
                                <span>Delivery Method</span>
                                <strong>Direct Download</strong>
                            </div>
                        </div>

                    </div>

                </div>

                {{-- Preparation Checklist --}}
                <div class="backup-checklist-card">

                    <div class="backup-sidebar-heading">
                        <div class="backup-sidebar-heading-icon checklist-icon">
                            <i class="fas fa-list-check"></i>
                        </div>

                        <div>
                            <h5>Before You Export</h5>
                            <p>Recommended backup practices</p>
                        </div>
                    </div>

                    <div class="backup-checklist">

                        <div class="backup-check-item">
                            <span><i class="fas fa-check"></i></span>
                            <p>Ensure your database is accessible.</p>
                        </div>

                        <div class="backup-check-item">
                            <span><i class="fas fa-check"></i></span>
                            <p>Check that sufficient storage is available.</p>
                        </div>

                        <div class="backup-check-item">
                            <span><i class="fas fa-check"></i></span>
                            <p>Store downloaded backups in a secure location.</p>
                        </div>

                        <div class="backup-check-item">
                            <span><i class="fas fa-check"></i></span>
                            <p>Keep multiple backup copies when possible.</p>
                        </div>

                    </div>

                </div>

                {{-- Security Notice --}}
                <div class="backup-security-card">

                    <div class="backup-security-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>

                    <div>
                        <h6>Protect Your Backup Files</h6>

                        <p>
                            Database exports may contain sensitive application
                            information. Keep downloaded files private and
                            restrict access to authorized personnel.
                        </p>
                    </div>

                </div>

            </div>

        </div>

        {{-- Footer Note --}}
        <div class="backup-page-footer">

            <div>
                <i class="fas fa-database"></i>
                Database Backup Center
            </div>

            <span>
                <i class="fas fa-lock"></i>
                Handle exported data responsibly.
            </span>

        </div>

    </div>

@stop
