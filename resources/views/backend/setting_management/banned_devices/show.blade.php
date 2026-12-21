
@extends('adminlte::page')

@section('title', 'View Banned Device')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/system_user/ban_device/show_page/show_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/system_user/ban_device/show_page/show_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/system_user/ban_device/show_page/show_details.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/system_user/ban_device/show_page/show_status.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/system_user/ban_device/show_page/show_resp.css') }}">
@stop

@section('content')
    <div class="bds-page-header">
        <div class="bds-header-content">
            <div class="bds-header-icon">
                <i class="fas fa-desktop"></i>
            </div>

            <div>
                <div class="bds-breadcrumb">
                    <span>Settings</span>
                    <i class="fas fa-chevron-right"></i>
                    <span>Security Management</span>
                    <i class="fas fa-chevron-right"></i>
                    <strong>Device Details</strong>
                </div>

                <h1>Banned Device Details</h1>
                <p>Review device information, ownership and access restrictions.</p>
            </div>
        </div>

        <div class="bds-header-actions">
            <a href="{{ route('banned_devices.edit', $device->id) }}" class="bds-edit-btn">
                <i class="fas fa-edit"></i> Edit Device
            </a>

            <a href="{{ route('banned_devices.index') }}" class="bds-back-btn">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <div class="bds-page">

        {{-- DEVICE OVERVIEW --}}
        <div class="bds-overview-card">
            <div class="bds-overview-main">
                <div class="bds-device-avatar">
                    <i class="fas fa-laptop"></i>
                </div>

                <div class="bds-overview-info">
                    <span class="bds-overview-label">DEVICE NAME</span>
                    <h2>{{ $device->device_name ?: 'Unknown Device' }}</h2>

                    <div class="bds-overview-meta">
                        <span>
                            <i class="fas fa-network-wired"></i>
                            {{ $device->ip_address ?: 'No IP address' }}
                        </span>

                        <span>
                            <i class="fas fa-desktop"></i>
                            {{ $device->device_type ?: 'Unspecified type' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="bds-overview-status">
                @if ($device->is_active)
                    <span class="bds-status-badge bds-status-banned">
                        <span></span> Banned
                    </span>
                    <small>Device access is restricted</small>
                @else
                    <span class="bds-status-badge bds-status-allowed">
                        <span></span> Allowed
                    </span>
                    <small>Device access is permitted</small>
                @endif
            </div>
        </div>

        <div class="bds-details-grid">

            {{-- DEVICE INFORMATION --}}
            <div class="bds-detail-card">
                <div class="bds-card-header">
                    <div class="bds-card-icon bds-icon-device">
                        <i class="fas fa-desktop"></i>
                    </div>
                    <div>
                        <h5>Device Information</h5>
                        <p>Network and hardware identification details.</p>
                    </div>
                </div>

                <div class="bds-card-body">
                    <div class="bds-detail-item">
                        <span>IP Address</span>
                        <strong>{{ $device->ip_address ?: 'N/A' }}</strong>
                    </div>

                    <div class="bds-detail-item">
                        <span>Device Name</span>
                        <strong>{{ $device->device_name ?: 'N/A' }}</strong>
                    </div>

                    <div class="bds-detail-item">
                        <span>Device Type</span>
                        <strong>{{ $device->device_type ?: 'N/A' }}</strong>
                    </div>

                    <div class="bds-detail-item">
                        <span>Assigned User</span>
                        <strong>{{ optional($device->user)->name ?: 'Unassigned' }}</strong>
                    </div>
                </div>
            </div>

            {{-- ACCESS INFORMATION --}}
            <div class="bds-detail-card">
                <div class="bds-card-header">
                    <div class="bds-card-icon bds-icon-security">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div>
                        <h5>Access Information</h5>
                        <p>Current device permission and restriction details.</p>
                    </div>
                </div>

                <div class="bds-card-body">
                    <div class="bds-detail-item">
                        <span>Current Status</span>
                        @if ($device->is_active)
                            <strong class="bds-inline-status bds-text-banned">
                                <i class="fas fa-ban"></i> Banned
                            </strong>
                        @else
                            <strong class="bds-inline-status bds-text-allowed">
                                <i class="fas fa-check-circle"></i> Allowed
                            </strong>
                        @endif
                    </div>

                    <div class="bds-detail-item">
                        <span>Associated User ID</span>
                        <strong>{{ $device->user_id ?: 'N/A' }}</strong>
                    </div>

                    <div class="bds-detail-item bds-reason-item">
                        <span>Restriction Reason</span>
                        <p>{{ $device->reason ?: 'No reason provided.' }}</p>
                    </div>
                </div>
            </div>

        </div>

        {{-- BOTTOM STATUS NOTICE --}}
        <div class="bds-security-notice {{ $device->is_active ? 'bds-notice-banned' : 'bds-notice-allowed' }}">
            <div class="bds-notice-icon">
                <i class="fas {{ $device->is_active ? 'fa-exclamation-triangle' : 'fa-check-circle' }}"></i>
            </div>

            <div>
                <strong>
                    {{ $device->is_active ? 'Device Access Restricted' : 'Device Access Permitted' }}
                </strong>
                <p>
                    {{ $device->is_active
                        ? 'This device is currently marked as banned in the system.'
                        : 'This device is currently marked as allowed in the system.' }}
                </p>
            </div>
        </div>

    </div>
@stop
