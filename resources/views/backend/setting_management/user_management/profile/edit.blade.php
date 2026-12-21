@extends('adminlte::page')

@section('title', 'Edit User Profile')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/user_profile/edit_page/edit_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/user_profile/edit_page/edit_profile.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/user_profile/edit_page/edit_form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/user_profile/edit_page/edit_password.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/user_profile/edit_page/edit_resp.css') }}">
@stop

@section('content')
    <div class="edit-page-header">
        <div>
            <span class="edit-eyebrow">
                <i class="fas fa-user-cog"></i>
                ACCOUNT MANAGEMENT
            </span>
            <h1>Edit Profile</h1>
            <p>Update your personal information, profile picture, and account password.</p>
        </div>

        <a href="{{ route('system_users.user_profile_show') }}" class="edit-back-btn">
            <i class="fas fa-arrow-left"></i>
            <span>Back to Profile</span>
        </a>
    </div>
    @php
        $profileImage = $user->profile_picture ? asset($user->profile_picture) : asset('uploads/images/default.jpg');
    @endphp

    <div class="container-fluid">

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="edit-validation-alert" id="validationAlert">
                <div class="validation-alert-icon">
                    <i class="fas fa-exclamation-circle"></i>
                </div>

                <div class="validation-alert-content">
                    <strong>Please review the following information.</strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>

                <button type="button" class="validation-close-btn" id="closeValidationAlert">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif


        <form action="{{ route('system_users.user_profile_update') }}" method="POST" enctype="multipart/form-data"
            id="profileUpdateForm" novalidate>

            @csrf
            @method('PUT')

            <div class="row">

                {{-- Main Form --}}
                <div class="col-xl-8 col-lg-7 mb-4">

                    {{-- Profile Picture Section --}}
                    <section class="edit-profile-card profile-image-card">

                        <div class="edit-card-header">
                            <div class="edit-card-heading-icon">
                                <i class="fas fa-camera"></i>
                            </div>

                            <div>
                                <h4>Profile Picture</h4>
                                <p>Personalize your account with a profile image.</p>
                            </div>
                        </div>

                        <div class="profile-image-content">

                            <div class="profile-preview-wrapper">
                                <img src="{{ $profileImage }}" alt="Profile Picture" id="profileImagePreview"
                                    class="profile-image-preview">

                                <label for="profile_picture" class="profile-image-upload-icon"
                                    title="Change profile picture">
                                    <i class="fas fa-camera"></i>
                                </label>
                            </div>

                            <div class="profile-image-details">
                                <h5>{{ $user->name }}</h5>
                                <span>{{ '@' . $user->username }}</span>

                                <p>
                                    Upload a professional profile picture.
                                    JPG, JPEG, PNG or WEBP are recommended.
                                </p>

                                <label for="profile_picture" class="choose-image-btn">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    Choose Image
                                </label>

                                <button type="button" class="remove-image-btn" id="resetProfileImage">
                                    <i class="fas fa-undo"></i>
                                    Reset Preview
                                </button>

                                <small id="selectedImageName" class="selected-image-name">
                                    No new image selected
                                </small>
                            </div>

                            <input type="file" name="profile_picture" id="profile_picture"
                                accept="image/jpeg,image/png,image/jpg,image/webp"
                                class="d-none @error('profile_picture') is-invalid @enderror">

                            @error('profile_picture')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror

                        </div>

                    </section>


                    {{-- Personal Information --}}
                    <section class="edit-profile-card mt-4">

                        <div class="edit-card-header">
                            <div class="edit-card-heading-icon">
                                <i class="fas fa-id-card"></i>
                            </div>

                            <div>
                                <h4>Personal Information</h4>
                                <p>Keep your personal and contact details up to date.</p>
                            </div>
                        </div>

                        <div class="edit-card-body">

                            <div class="edit-form-section-label">
                                <i class="fas fa-user"></i>
                                BASIC INFORMATION
                            </div>

                            <div class="row">

                                <div class="col-md-6 mb-4">
                                    <label for="name" class="edit-form-label">
                                        Full Name <span>*</span>
                                    </label>

                                    <div class="edit-input-wrapper">
                                        <i class="fas fa-user edit-input-icon"></i>

                                        <input type="text" name="name" id="name"
                                            class="form-control edit-form-control @error('name') is-invalid @enderror"
                                            value="{{ old('name', $user->name) }}" placeholder="Enter your full name"
                                            required>
                                    </div>

                                    @error('name')
                                        <div class="edit-field-error">{{ $message }}</div>
                                    @enderror
                                </div>


                                <div class="col-md-6 mb-4">
                                    <label for="username" class="edit-form-label">
                                        Username <span>*</span>
                                    </label>

                                    <div class="edit-input-wrapper">
                                        <i class="fas fa-at edit-input-icon"></i>

                                        <input type="text" name="username" id="username"
                                            class="form-control edit-form-control @error('username') is-invalid @enderror"
                                            value="{{ old('username', $user->username) }}"
                                            placeholder="Enter your username" required>
                                    </div>

                                    @error('username')
                                        <div class="edit-field-error">{{ $message }}</div>
                                    @enderror
                                </div>


                                <div class="col-md-12 mb-4">
                                    <label for="email" class="edit-form-label">
                                        Email Address <span>*</span>
                                    </label>

                                    <div class="edit-input-wrapper">
                                        <i class="fas fa-envelope edit-input-icon"></i>

                                        <input type="email" name="email" id="email"
                                            class="form-control edit-form-control @error('email') is-invalid @enderror"
                                            value="{{ old('email', $user->email) }}" placeholder="example@email.com"
                                            required>
                                    </div>

                                    @error('email')
                                        <div class="edit-field-error">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>


                            <div class="edit-form-section-label mt-2">
                                <i class="fas fa-address-book"></i>
                                CONTACT INFORMATION
                            </div>

                            <div class="row">

                                <div class="col-md-6 mb-4">
                                    <label for="phone" class="edit-form-label">
                                        Primary Phone
                                    </label>

                                    <div class="edit-input-wrapper">
                                        <i class="fas fa-phone edit-input-icon"></i>

                                        <input type="text" name="phone" id="phone"
                                            class="form-control edit-form-control @error('phone') is-invalid @enderror"
                                            value="{{ old('phone', $user->phone) }}" placeholder="Enter primary phone">
                                    </div>

                                    @error('phone')
                                        <div class="edit-field-error">{{ $message }}</div>
                                    @enderror
                                </div>


                                <div class="col-md-6 mb-4">
                                    <label for="phone_2" class="edit-form-label">
                                        Alternative Phone
                                    </label>

                                    <div class="edit-input-wrapper">
                                        <i class="fas fa-mobile-alt edit-input-icon"></i>

                                        <input type="text" name="phone_2" id="phone_2"
                                            class="form-control edit-form-control @error('phone_2') is-invalid @enderror"
                                            value="{{ old('phone_2', $user->phone_2) }}"
                                            placeholder="Enter alternative phone">
                                    </div>

                                    @error('phone_2')
                                        <div class="edit-field-error">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                        </div>

                    </section>


                    {{-- Password Section --}}
                    <section class="edit-profile-card password-edit-card mt-4">

                        <div class="edit-card-header">
                            <div class="edit-card-heading-icon password-heading-icon">
                                <i class="fas fa-lock"></i>
                            </div>

                            <div>
                                <h4>Change Password</h4>
                                <p>Update your password to keep your account secure.</p>
                            </div>
                        </div>

                        <div class="edit-card-body">

                            <div class="password-notice">
                                <i class="fas fa-info-circle"></i>
                                Leave these fields empty if you do not want to change your password.
                            </div>

                            <div class="row">

                                <div class="col-md-12 mb-4">
                                    <label for="current_password" class="edit-form-label">
                                        Current Password
                                    </label>

                                    <div class="edit-password-wrapper">
                                        <i class="fas fa-key edit-input-icon"></i>

                                        <input type="password" name="current_password" id="current_password"
                                            class="form-control edit-form-control password-input @error('current_password') is-invalid @enderror"
                                            placeholder="Enter your current password" autocomplete="current-password">

                                        <button type="button" class="password-toggle-btn" data-target="current_password"
                                            aria-label="Show current password">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>

                                    @error('current_password')
                                        <div class="edit-field-error">{{ $message }}</div>
                                    @enderror
                                </div>


                                <div class="col-md-6 mb-4">
                                    <label for="new_password" class="edit-form-label">
                                        New Password
                                    </label>

                                    <div class="edit-password-wrapper">
                                        <i class="fas fa-lock edit-input-icon"></i>

                                        <input type="password" name="new_password" id="new_password"
                                            class="form-control edit-form-control password-input @error('new_password') is-invalid @enderror"
                                            placeholder="Enter new password" autocomplete="new-password">

                                        <button type="button" class="password-toggle-btn" data-target="new_password"
                                            aria-label="Show new password">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>

                                    @error('new_password')
                                        <div class="edit-field-error">{{ $message }}</div>
                                    @enderror
                                </div>


                                <div class="col-md-6 mb-4">
                                    <label for="confirm_password" class="edit-form-label">
                                        Confirm New Password
                                    </label>

                                    <div class="edit-password-wrapper">
                                        <i class="fas fa-shield-alt edit-input-icon"></i>

                                        <input type="password" name="confirm_password" id="confirm_password"
                                            class="form-control edit-form-control password-input"
                                            placeholder="Confirm new password" autocomplete="new-password">

                                        <button type="button" class="password-toggle-btn" data-target="confirm_password"
                                            aria-label="Show confirm password">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>

                                    <div id="passwordMatchMessage" class="password-match-message"></div>
                                </div>

                            </div>

                        </div>

                    </section>


                    {{-- Form Actions --}}
                    <div class="edit-form-actions">

                        <a href="{{ route('system_users.user_profile_show') }}" class="cancel-edit-btn">
                            <i class="fas fa-times"></i>
                            Cancel
                        </a>

                        <button type="submit" class="save-profile-btn" id="saveProfileBtn">
                            <i class="fas fa-save"></i>
                            <span>Save Changes</span>
                        </button>

                    </div>

                </div>


                {{-- Right Sidebar --}}
                <div class="col-xl-4 col-lg-5 mb-4">

                    <div class="edit-sidebar-card">

                        <div class="edit-sidebar-top">
                            <i class="fas fa-user-edit"></i>
                            <h4>Profile Settings</h4>
                            <p>Manage your account information in one place.</p>
                        </div>

                        <div class="edit-sidebar-body">

                            <div class="sidebar-info-item">
                                <div class="sidebar-info-icon">
                                    <i class="fas fa-user"></i>
                                </div>

                                <div>
                                    <span>Account Name</span>
                                    <strong>{{ $user->name }}</strong>
                                </div>
                            </div>

                            <div class="sidebar-info-item">
                                <div class="sidebar-info-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>

                                <div>
                                    <span>Email Address</span>
                                    <strong>{{ $user->email }}</strong>
                                </div>
                            </div>

                            <div class="sidebar-info-item">
                                <div class="sidebar-info-icon">
                                    <i class="fas fa-phone"></i>
                                </div>

                                <div>
                                    <span>Primary Phone</span>
                                    <strong>{{ $user->phone ?? 'Not Provided' }}</strong>
                                </div>
                            </div>

                        </div>

                    </div>


                    <div class="edit-guideline-card mt-4">

                        <div class="guideline-icon">
                            <i class="fas fa-lightbulb"></i>
                        </div>

                        <h5>Profile Tips</h5>

                        <ul>
                            <li>
                                <i class="fas fa-check"></i>
                                Use your real and complete name.
                            </li>

                            <li>
                                <i class="fas fa-check"></i>
                                Keep your email address up to date.
                            </li>

                            <li>
                                <i class="fas fa-check"></i>
                                Add a valid contact number.
                            </li>

                            <li>
                                <i class="fas fa-check"></i>
                                Use a strong and unique password.
                            </li>
                        </ul>

                    </div>


                    <div class="edit-security-note mt-4">
                        <i class="fas fa-shield-alt"></i>

                        <div>
                            <strong>Your Privacy Matters</strong>
                            <p>
                                Never share your password with anyone.
                                Always keep your account credentials private.
                            </p>
                        </div>
                    </div>

                </div>

            </div>

        </form>

    </div>

@stop

@section('js')
    <script src="{{ asset('js/backend/user_profile/edit_page/edit_profile.js') }}"></script>
    <script src="{{ asset('js/backend/user_profile/edit_page/edit_password.js') }}"></script>
    <script src="{{ asset('js/backend/user_profile/edit_page/edit_validation.js') }}"></script>
@stop
