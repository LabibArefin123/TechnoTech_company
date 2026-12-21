@extends('adminlte::page')

@section('title', 'Banned Devices')

@section('adminlte_css')
    <link rel="stylesheet"
        href="{{ asset('css/backend/setting_management/system_user/ban_device/index_page/ban_device_base.css') }}">
    <link rel="stylesheet"
        href="{{ asset('css/backend/setting_management/system_user/ban_device/index_page/ban_device_header.css') }}">
    <link rel="stylesheet"
        href="{{ asset('css/backend/setting_management/system_user/ban_device/index_page/ban_device_table.css') }}">
    <link rel="stylesheet"
        href="{{ asset('css/backend/setting_management/system_user/ban_device/index_page/ban_device_actions.css') }}">
    <link rel="stylesheet"
        href="{{ asset('css/backend/setting_management/system_user/ban_device/index_page/ban_device_resp.css') }}">
@stop

@section('content')
    <div class="bd-page-header">
        <div class="bd-header-content">
            <div class="bd-header-icon">
                <i class="fas fa-shield-alt"></i>
            </div>

            <div>
                <div class="bd-breadcrumb">
                    <span>Settings</span>
                    <i class="fas fa-chevron-right"></i>
                    <span>Security Management</span>
                    <i class="fas fa-chevron-right"></i>
                    <strong>Banned Devices</strong>
                </div>

                <h1>Banned Devices</h1>
                <p>Manage restricted devices and their access permissions.</p>
            </div>
        </div>

        <a href="{{ route('banned_devices.create') }}" class="bd-add-btn">
            <i class="fas fa-plus"></i>
            <span>Add Device</span>
        </a>
    </div>
    <div class="bd-summary-grid">
        <div class="bd-summary-card">
            <div class="bd-summary-icon bd-icon-total">
                <i class="fas fa-desktop"></i>
            </div>
            <div>
                <span>Total Devices</span>
                <h3>{{ $devices->count() }}</h3>
            </div>
        </div>

        <div class="bd-summary-card">
            <div class="bd-summary-icon bd-icon-banned">
                <i class="fas fa-ban"></i>
            </div>
            <div>
                <span>Banned Devices</span>
                <h3>{{ $devices->where('is_active', true)->count() }}</h3>
            </div>
        </div>

        <div class="bd-summary-card">
            <div class="bd-summary-icon bd-icon-allowed">
                <i class="fas fa-check-circle"></i>
            </div>
            <div>
                <span>Allowed Devices</span>
                <h3>{{ $devices->where('is_active', false)->count() }}</h3>
            </div>
        </div>
    </div>

    <div class="bd-table-card">
        <div class="bd-table-header">
            <div>
                <h5><i class="fas fa-list-ul"></i> Device Records</h5>
                <p>Review and manage registered device restrictions.</p>
            </div>

            <div class="bd-record-count">
                <i class="fas fa-database"></i>
                {{ $devices->count() }} Records
            </div>
        </div>

        <div class="bd-table-wrapper">
            <table class="table bd-table" id="dataTables">
                <thead>
                    <tr>
                        <th width="65">#</th>
                        <th>IP Address</th>
                        <th>Device</th>
                        <th>User</th>
                        <th>Status</th>
                        <th width="190">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($devices as $device)
                        <tr>
                            <td>
                                <span class="bd-row-number">{{ $loop->iteration }}</span>
                            </td>

                            <td>
                                <div class="bd-ip-cell">
                                    <i class="fas fa-network-wired"></i>
                                    <span>{{ $device->ip_address ?: 'N/A' }}</span>
                                </div>
                            </td>

                            <td>
                                <div class="bd-device-cell">
                                    <div class="bd-device-icon">
                                        <i class="fas fa-laptop"></i>
                                    </div>
                                    <div>
                                        <strong>{{ $device->device_name ?: 'Unknown Device' }}</strong>
                                        <small>{{ $device->device_type ?: 'Unspecified type' }}</small>
                                    </div>
                                </div>
                            </td>

                            <td>
                                @if ($device->user)
                                    <div class="bd-user-cell">
                                        <div class="bd-user-avatar">
                                            {{ strtoupper(substr($device->user->name, 0, 1)) }}
                                        </div>
                                        <span>{{ $device->user->name }}</span>
                                    </div>
                                @else
                                    <span class="bd-muted-text">Unassigned</span>
                                @endif
                            </td>

                            <td>
                                @if ($device->is_active)
                                    <span class="bd-status bd-status-banned">
                                        <span></span> Banned
                                    </span>
                                @else
                                    <span class="bd-status bd-status-allowed">
                                        <span></span> Allowed
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="bd-action-group">
                                    <a href="{{ route('banned_devices.show', $device->id) }}"
                                        class="bd-action-btn bd-view-btn" title="View device">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('banned_devices.edit', $device->id) }}"
                                        class="bd-action-btn bd-edit-btn" title="Edit device">
                                        <i class="fas fa-pen"></i>
                                    </a>

                                    <form action="{{ route('banned_devices.destroy', $device->id) }}" method="POST"
                                        class="js-delete-confirm d-inline"
                                        data-confirm-title="Delete Banned Device?"
                                        data-confirm-message="Are you sure you want to delete this device? This action cannot be undone."
                                        data-confirm-button="Yes, Delete">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="bd-action-btn bd-delete-btn" title="Delete device">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="bd-empty-state">
                                    <div class="bd-empty-icon">
                                        <i class="fas fa-desktop"></i>
                                    </div>
                                    <h5>No Device Records Found</h5>
                                    <p>There are currently no devices in this section.</p>
                                    <a href="{{ route('banned_devices.create') }}" class="bd-add-btn">
                                        <i class="fas fa-plus"></i> Add First Device
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop
