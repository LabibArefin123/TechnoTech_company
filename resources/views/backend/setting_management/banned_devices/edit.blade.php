
@extends('adminlte::page')

@section('title', 'Edit Banned Device')

@section('adminlte_css')
<link rel="stylesheet" href="{{ asset('css/backend/setting_management/system_user/ban_device/form_page/ban_device_form_base.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/setting_management/system_user/ban_device/form_page/ban_device_form_header.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/setting_management/system_user/ban_device/form_page/ban_device_form_fields.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/setting_management/system_user/ban_device/form_page/ban_device_form_actions.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/setting_management/system_user/ban_device/form_page/ban_device_form_resp.css') }}">
@stop

@section('content_header')
    <div class="bdf-page-header">
        <div class="bdf-header-content">
            <div class="bdf-header-icon">
                <i class="fas fa-edit"></i>
            </div>

            <div>
                <div class="bdf-breadcrumb">
                    <span>Settings</span>
                    <i class="fas fa-chevron-right"></i>
                    <span>Security Management</span>
                    <i class="fas fa-chevron-right"></i>
                    <strong>Edit Device</strong>
                </div>

                <h1>Edit Banned Device</h1>
                <p>Update device information, ownership and access restrictions.</p>
            </div>
        </div>

        <a href="{{ route('banned_devices.index') }}" class="bdf-back-btn">
            <i class="fas fa-arrow-left"></i> Back to Devices
        </a>
    </div>
@stop

@section('content')
    <div class="bdf-page">
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Please correct the following errors:</strong>
                <ul class="mb-0 mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('banned_devices.update', $device->id) }}">
            @csrf
            @method('PUT')

            <div class="bdf-form-row">
                {{-- DEVICE INFORMATION --}}
                <div class="bdf-card bdf-card-accent-device">
                    <div class="bdf-card-header">
                        <div class="bdf-section-icon bdf-device-icon">
                            <i class="fas fa-desktop"></i>
                        </div>
                        <div>
                            <h5>Device Information</h5>
                            <p>Basic device and network details.</p>
                        </div>
                    </div>

                    <div class="bdf-card-body">
                        <div class="bdf-form-group">
                            <label>IP Address</label>
                            <input type="text" name="ip_address"
                                class="bdf-form-control @error('ip_address') is-invalid @enderror"
                                value="{{ old('ip_address', $device->ip_address) }}"
                                placeholder="e.g. 192.168.1.1">
                            @error('ip_address')
                                <span class="bdf-form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="bdf-form-group">
                            <label>Device Name</label>
                            <input type="text" name="device_name"
                                class="bdf-form-control @error('device_name') is-invalid @enderror"
                                value="{{ old('device_name', $device->device_name) }}"
                                placeholder="Enter device name">
                            @error('device_name')
                                <span class="bdf-form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="bdf-form-group">
                            <label>Device Type</label>
                            <input type="text" name="device_type"
                                class="bdf-form-control @error('device_type') is-invalid @enderror"
                                value="{{ old('device_type', $device->device_type) }}"
                                placeholder="e.g. Desktop, Mobile, Tablet">
                            @error('device_type')
                                <span class="bdf-form-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- ACCESS SETTINGS --}}
                <div class="bdf-card bdf-card-accent-settings">
                    <div class="bdf-card-header">
                        <div class="bdf-section-icon bdf-settings-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div>
                            <h5>Access Settings</h5>
                            <p>Manage device ownership and restriction status.</p>
                        </div>
                    </div>

                    <div class="bdf-card-body">
                        <div class="bdf-form-group">
                            <label>User</label>
                            <select name="user_id" class="bdf-form-control bdf-select2">
                                <option value="">None</option>
                                @foreach ($users as $id => $name)
                                    <option value="{{ $id }}"
                                        {{ old('user_id', $device->user_id) == $id ? 'selected' : '' }}>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <span class="bdf-form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="bdf-form-group">
                            <label>Device Status</label>
                            <select name="is_active" class="bdf-form-control">
                                <option value="1" {{ (string) old('is_active', $device->is_active) === '1' ? 'selected' : '' }}>
                                    Banned
                                </option>
                                <option value="0" {{ (string) old('is_active', $device->is_active) === '0' ? 'selected' : '' }}>
                                    Allowed
                                </option>
                            </select>
                            @error('is_active')
                                <span class="bdf-form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="bdf-form-group">
                            <label>Reason</label>
                            <textarea name="reason" rows="3"
                                class="bdf-form-control"
                                placeholder="Enter the reason for restricting this device...">{{ old('reason', $device->reason) }}</textarea>
                            @error('reason')
                                <span class="bdf-form-error">{{ $message }}</span>
                            @enderror
                            <small class="bdf-form-hint">Optional notes about this device restriction.</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bdf-card mt-3">
                <div class="bdf-form-footer">
                    <a href="{{ route('banned_devices.index') }}" class="bdf-cancel-btn">
                        Cancel
                    </a>

                    <button type="submit" class="bdf-submit-btn bdf-submit-edit">
                        <i class="fas fa-save"></i> Update Device
                    </button>
                </div>
            </div>
        </form>
    </div>
@stop

@push('js')
    <script>
        $(function () {
            $('.bdf-select2').select2({
                placeholder: 'Select user',
                allowClear: true,
                width: '100%'
            });
        });
    </script>
@endpush
