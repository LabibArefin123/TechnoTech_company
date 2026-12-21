@extends('adminlte::page')

@section('title', 'Ban Details')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/system_user/ban_user/show_page/ban_show_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/system_user/ban_user/show_page/ban_show_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/system_user/ban_user/show_page/ban_show_details.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/system_user/ban_user/show_page/ban_show_actions.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/system_user/ban_user/show_page/ban_show_resp.css') }}">
@stop

@section('content')
    <div class="ban-show-container">
        {{-- Header --}}
        <div class="ban-show-header">
            <div class="ban-show-heading">
                <div class="ban-show-breadcrumb">
                    <span>User Security Management</span>
                    <i class="fas fa-chevron-right"></i>
                    <a href="{{ route('ban_users.index') }}">Banned Users</a>
                    <i class="fas fa-chevron-right"></i>
                    <strong>Ban Details</strong>
                </div>

                <span class="ban-show-eyebrow">
                    <i class="fas fa-user-shield"></i>
                    ACCOUNT RESTRICTION DETAILS
                </span>

                <h1>Ban Details</h1>
                <p>Review account restriction information and user security status.</p>
            </div>

            <a href="{{ route('ban_users.index') }}" class="ban-show-back-btn">
                <i class="fas fa-arrow-left"></i>
                Back to Users
            </a>
        </div>

        {{-- User Overview --}}
        <div class="ban-show-overview">
            <div class="ban-show-user-icon">
                <i class="fas fa-user-lock"></i>
            </div>

            <div class="ban-show-user-info">
                <span>Restricted Account</span>
                <h3>{{ $ban_user->user->name ?? 'N/A' }}</h3>
                <small>
                    <i class="fas fa-envelope"></i>
                    {{ $ban_user->user->email ?? 'N/A' }}
                </small>
            </div>

            <div class="ban-show-overview-status">
                @if ($ban_user->is_banned)
                    <span class="ban-status-badge banned">
                        <i class="fas fa-ban"></i> Banned
                    </span>
                @else
                    <span class="ban-status-badge active">
                        <i class="fas fa-check-circle"></i> Active
                    </span>
                @endif
            </div>
        </div>

        {{-- Details Card --}}
        <div class="ban-show-card">

            <div class="ban-show-card-header">
                <div>
                    <h3>
                        <i class="fas fa-info-circle"></i>
                        Restriction Information
                    </h3>
                    <p>Account details and recorded ban information.</p>
                </div>

                <span class="ban-show-card-tag">
                    <i class="fas fa-shield-alt"></i>
                    Security Record
                </span>
            </div>

            <div class="ban-show-card-body">

                <div class="ban-show-section-title">
                    <i class="fas fa-user"></i>
                    User Information
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="ban-show-field">
                            <label>Full Name</label>
                            <div class="ban-show-value">
                                <i class="fas fa-user-circle"></i>
                                {{ $ban_user->user->name ?? 'N/A' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="ban-show-field">
                            <label>User ID</label>
                            <div class="ban-show-value">
                                <i class="fas fa-id-card"></i>
                                {{ $ban_user->user_id }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="ban-show-field">
                            <label>Email Address</label>
                            <div class="ban-show-value">
                                <i class="fas fa-envelope"></i>
                                {{ $ban_user->user->email ?? 'N/A' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="ban-show-field">
                            <label>Username</label>
                            <div class="ban-show-value">
                                <i class="fas fa-at"></i>
                                {{ $ban_user->user->username ?? 'N/A' }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="ban-show-divider"></div>

                <div class="ban-show-section-title">
                    <i class="fas fa-user-shield"></i>
                    Restriction Details
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="ban-show-field">
                            <label>Banned At</label>
                            <div class="ban-show-value">
                                <i class="far fa-calendar-alt"></i>
                                {{ $ban_user->banned_at ? \Carbon\Carbon::parse($ban_user->banned_at)->format('d M Y, h:i A') : 'Not Available' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="ban-show-field">
                            <label>Account Status</label>
                            <div class="ban-show-value ban-show-status-value">
                                @if ($ban_user->is_banned)
                                    <span class="ban-status-badge banned">
                                        <i class="fas fa-ban"></i> Banned
                                    </span>
                                @else
                                    <span class="ban-status-badge active">
                                        <i class="fas fa-check-circle"></i> Active
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="ban-show-field">
                            <label>Ban Reason</label>
                            <div class="ban-show-reason">
                                <i class="fas fa-comment-alt"></i>
                                <span>{{ $ban_user->ban_reason ?: 'No ban reason provided.' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="ban-show-card-footer">
                <span>
                    <i class="fas fa-info-circle"></i>
                    This page displays the recorded restriction information.
                </span>

                <div class="ban-show-footer-actions">
                    <a href="{{ route('ban_users.index') }}" class="ban-show-secondary-btn">
                        <i class="fas fa-arrow-left"></i>
                        Back
                    </a>

                    <a href="{{ route('ban_users.edit', $ban_user->id) }}" class="ban-show-edit-btn">
                        <i class="fas fa-edit"></i>
                        Edit Reason
                    </a>
                </div>
            </div>
        </div>
    </div>
@stop
