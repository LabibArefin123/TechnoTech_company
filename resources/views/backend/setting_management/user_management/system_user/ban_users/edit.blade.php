
@extends('adminlte::page')

@section('title', 'Edit Ban Details')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/system_user/ban_user/edit_page/ban_edit_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/system_user/ban_user/edit_page/ban_edit_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/system_user/ban_user/edit_page/ban_edit_form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/system_user/ban_user/edit_page/ban_edit_actions.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/system_user/ban_user/edit_page/ban_edit_resp.css') }}">
@stop

@section('content')
    <div class="ban-edit-container">
        {{-- Header --}}
        <div class="ban-edit-header">
            <div>
                <div class="ban-edit-breadcrumb">
                    <span>User Security Management</span>
                    <i class="fas fa-chevron-right"></i>
                    <a href="{{ route('ban_users.index') }}">Banned Users</a>
                    <i class="fas fa-chevron-right"></i>
                    <strong>Edit Details</strong>
                </div>

                <span class="ban-edit-eyebrow">
                    <i class="fas fa-user-edit"></i>
                    ACCOUNT RESTRICTION MANAGEMENT
                </span>

                <h1>Edit Ban Details</h1>
                <p>Update the restriction reason for the selected user account.</p>
            </div>

            <a href="{{ route('ban_users.index') }}" class="ban-edit-back-btn">
                <i class="fas fa-arrow-left"></i>
                Back to Users
            </a>
        </div>

        {{-- User Summary --}}
        <div class="ban-edit-user-card">
            <div class="ban-edit-user-icon">
                <i class="fas fa-user-lock"></i>
            </div>

            <div class="ban-edit-user-info">
                <span>Selected User</span>
                <h3>{{ $ban_user->user->name ?? 'N/A' }}</h3>
                <small>{{ $ban_user->user->email ?? 'N/A' }}</small>
            </div>

            <div class="ban-edit-user-status">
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

        {{-- Edit Form --}}
        <div class="ban-edit-card">

            <div class="ban-edit-card-header">
                <div>
                    <h3>
                        <i class="fas fa-edit"></i>
                        Update Restriction Information
                    </h3>
                    <p>Review the account information and edit the ban reason.</p>
                </div>

                <span class="ban-edit-card-tag">
                    <i class="fas fa-lock"></i>
                    Restricted Access
                </span>
            </div>

            <form action="{{ route('ban_users.update', $ban_user->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="ban-edit-card-body">

                    {{-- User Information --}}
                    <div class="ban-edit-section-title">
                        <i class="fas fa-user"></i>
                        User Information
                    </div>

                    <div class="row">

                        <div class="col-md-6">
                            <div class="ban-edit-field">
                                <label>User Name</label>
                                <input type="text"
                                       class="form-control"
                                       value="{{ $ban_user->user->name ?? 'N/A' }}"
                                       disabled>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="ban-edit-field">
                                <label>Email Address</label>
                                <input type="text"
                                       class="form-control"
                                       value="{{ $ban_user->user->email ?? 'N/A' }}"
                                       disabled>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="ban-edit-field">
                                <label>Username</label>
                                <input type="text"
                                       class="form-control"
                                       value="{{ $ban_user->user->username ?? 'N/A' }}"
                                       disabled>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="ban-edit-field">
                                <label>Banned At</label>
                                <input type="text"
                                       class="form-control"
                                       value="{{ $ban_user->banned_at
                                            ? \Carbon\Carbon::parse($ban_user->banned_at)->format('d M Y, h:i A')
                                            : 'Not Available' }}"
                                       disabled>
                            </div>
                        </div>

                    </div>

                    <div class="ban-edit-divider"></div>

                    {{-- Ban Reason --}}
                    <div class="ban-edit-section-title">
                        <i class="fas fa-comment-alt"></i>
                        Restriction Reason
                    </div>

                    <div class="ban-edit-field">
                        <label for="ban_reason">
                            Ban Reason
                            <span class="ban-edit-optional">Optional</span>
                        </label>

                        <textarea name="ban_reason"
                                  id="ban_reason"
                                  rows="5"
                                  maxlength="1000"
                                  class="form-control @error('ban_reason') is-invalid @enderror"
                                  placeholder="Enter the reason for restricting this user account...">{{ old('ban_reason', $ban_user->ban_reason) }}</textarea>

                        @error('ban_reason')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror

                        <small class="ban-edit-help">
                            <i class="fas fa-info-circle"></i>
                            Maximum 1000 characters. Leave empty if no reason is required.
                        </small>
                    </div>

                    <div class="ban-edit-notice">
                        <i class="fas fa-shield-alt"></i>
                        <span>
                            Updating this information will not unban the user.
                            The account restriction status remains unchanged.
                        </span>
                    </div>

                </div>

                {{-- Actions --}}
                <div class="ban-edit-card-footer">

                    <a href="{{ route('ban_users.show', $ban_user->id) }}"
                       class="ban-edit-cancel-btn">
                        <i class="fas fa-times"></i>
                        Cancel
                    </a>

                    <button type="submit" class="ban-edit-submit-btn">
                        <i class="fas fa-save"></i>
                        Update Ban Details
                    </button>
                </div>
            </form>
        </div>
    </div>
@stop
