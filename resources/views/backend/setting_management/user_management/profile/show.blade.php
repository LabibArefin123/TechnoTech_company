@extends('adminlte::page')

@section('title', 'My Profile')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/user_profile/show_page/show_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/user_profile/show_page/show_profile.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/user_profile/show_page/show_info.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/user_profile/show_page/show_resp.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/user_profile/show_page/show_animate.css') }}">
@stop

@section('content')
    <div class="profile-page-header">
        <div>
            <span class="profile-eyebrow">
                <i class="fas fa-user-circle"></i> ACCOUNT MANAGEMENT
            </span>
            <h1>My Profile</h1>
            <p>Manage your personal information and account details.</p>
        </div>

        <a href="{{ route('system_users.user_profile_edit') }}" class="btn profile-edit-btn" id="editProfileBtn">
            <i class="fas fa-pen-to-square"></i>
            <span>Edit Profile</span>
        </a>
    </div>
    @php
        $profileImage = $user->profile_picture ? asset($user->profile_picture) : asset('uploads/images/default.jpg');

        $profileFields = [$user->name, $user->username, $user->email, $user->phone];

        $completedFields = count(array_filter($profileFields, fn($field) => filled($field)));
        $profileCompletion = round(($completedFields / count($profileFields)) * 100);
    @endphp

    <div class="container-fluid profile-page">

        {{-- Profile Hero --}}
        <section class="profile-hero profile-reveal">

            <div class="profile-hero-decoration"></div>

            <div class="profile-hero-content">

                <div class="profile-avatar-wrapper">
                    <img src="{{ $profileImage }}" alt="{{ $user->name }}" class="profile-avatar" id="profileImage">

                    <span class="profile-avatar-indicator" title="Profile image"></span>
                </div>

                <div class="profile-hero-info">

                    <span class="profile-role-label">
                        <i class="fas fa-user-shield"></i>
                        ACCOUNT PROFILE
                    </span>

                    <h2>{{ $user->name }}</h2>

                    <p class="profile-username">
                        <i class="fas fa-at"></i>
                        {{ $user->username }}
                    </p>

                    <div class="profile-hero-meta">
                        <span>
                            <i class="fas fa-envelope"></i>
                            {{ $user->email }}
                        </span>

                        <span>
                            <i class="fas fa-phone"></i>
                            {{ $user->phone ?? 'Phone not provided' }}
                        </span>
                    </div>

                </div>

                <div class="profile-hero-action">
                    <span>PERSONAL ACCOUNT</span>
                    <i class="fas fa-fingerprint"></i>
                </div>

            </div>

        </section>


        {{-- Profile Overview --}}
        <div class="profile-section-heading">
            <div>
                <span class="section-eyebrow">ACCOUNT OVERVIEW</span>
                <h3>Profile Overview</h3>
                <p>A quick overview of your account information.</p>
            </div>
        </div>


        <div class="row profile-overview-row">

            <div class="col-xl-4 col-md-6 mb-4">
                <div class="profile-overview-card">
                    <div class="overview-icon overview-icon-purple">
                        <i class="fas fa-user"></i>
                    </div>

                    <div>
                        <span>Username</span>
                        <h4>{{ $user->username }}</h4>
                        <small>Your account identity</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6 mb-4">
                <div class="profile-overview-card">
                    <div class="overview-icon overview-icon-blue">
                        <i class="fas fa-envelope"></i>
                    </div>

                    <div>
                        <span>Email Address</span>
                        <h4 class="overview-email">{{ $user->email }}</h4>
                        <small>Primary email address</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6 mb-4">
                <div class="profile-overview-card">
                    <div class="overview-icon overview-icon-green">
                        <i class="fas fa-phone"></i>
                    </div>

                    <div>
                        <span>Primary Phone</span>
                        <h4>{{ $user->phone ?? 'Not Provided' }}</h4>
                        <small>Contact information</small>
                    </div>
                </div>
            </div>

        </div>


        {{-- Main Information --}}
        <div class="row">

            <div class="col-lg-8 mb-4">

                <section class="profile-information-card">

                    <div class="information-card-header">
                        <div class="information-heading-icon">
                            <i class="fas fa-id-card"></i>
                        </div>

                        <div>
                            <h4>Personal Information</h4>
                            <p>Your personal and contact details.</p>
                        </div>

                        <span class="information-status">
                            <i class="fas fa-check-circle"></i>
                            Profile
                        </span>
                    </div>

                    <div class="information-card-body">

                        <div class="information-item">
                            <div class="information-icon">
                                <i class="fas fa-user"></i>
                            </div>

                            <div>
                                <span>Full Name</span>
                                <strong>{{ $user->name }}</strong>
                            </div>
                        </div>

                        <div class="information-item">
                            <div class="information-icon">
                                <i class="fas fa-at"></i>
                            </div>

                            <div>
                                <span>Username</span>
                                <strong>{{ $user->username }}</strong>
                            </div>
                        </div>

                        <div class="information-item">
                            <div class="information-icon">
                                <i class="fas fa-envelope"></i>
                            </div>

                            <div>
                                <span>Email Address</span>
                                <strong>{{ $user->email }}</strong>
                            </div>
                        </div>

                        <div class="information-item">
                            <div class="information-icon">
                                <i class="fas fa-phone"></i>
                            </div>

                            <div>
                                <span>Primary Phone</span>
                                <strong>{{ $user->phone ?? 'Not Provided' }}</strong>
                            </div>
                        </div>

                        <div class="information-item">
                            <div class="information-icon">
                                <i class="fas fa-mobile-alt"></i>
                            </div>

                            <div>
                                <span>Alternative Phone</span>
                                <strong>{{ $user->phone_2 ?? 'Not Provided' }}</strong>
                            </div>
                        </div>

                    </div>

                    <div class="information-card-footer">
                        <span>
                            <i class="fas fa-lock"></i>
                            Your personal information is protected.
                        </span>

                        <a href="{{ route('system_users.user_profile_edit') }}">
                            Update Information
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>

                </section>

            </div>


            {{-- Account Sidebar --}}
            <div class="col-lg-4 mb-4">

                <section class="profile-completion-card">

                    <div class="completion-card-heading">
                        <div>
                            <span>ACCOUNT HEALTH</span>
                            <h4>Profile Completion</h4>
                        </div>

                        <i class="fas fa-chart-pie"></i>
                    </div>

                    <div class="completion-circle-wrapper">

                        <div class="completion-circle" id="profileCompletionCircle"
                            data-progress="{{ $profileCompletion }}">

                            <div class="completion-circle-inner">
                                <strong>{{ $profileCompletion }}%</strong>
                                <span>Completed</span>
                            </div>

                        </div>

                    </div>

                    <p class="completion-description">
                        Keep your account information updated for a better
                        account management experience.
                    </p>

                    <div class="completion-progress">
                        <div class="completion-progress-label">
                            <span>Profile progress</span>
                            <strong>{{ $profileCompletion }}%</strong>
                        </div>

                        <div class="progress">
                            <div class="progress-bar" id="profileProgressBar" role="progressbar"
                                data-progress="{{ $profileCompletion }}" aria-valuenow="{{ $profileCompletion }}"
                                aria-valuemin="0" aria-valuemax="100">
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('system_users.user_profile_edit') }}" class="completion-edit-btn">
                        <i class="fas fa-edit"></i>
                        Complete Your Profile
                    </a>

                </section>


                <section class="profile-security-card">

                    <div class="security-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>

                    <div>
                        <h5>Account Privacy</h5>
                        <p>
                            Your profile information is intended for
                            authorized account management.
                        </p>
                    </div>

                    <div class="security-footer">
                        <i class="fas fa-lock"></i>
                        Secure Account Information
                    </div>

                </section>

            </div>

        </div>

    </div>

@stop

@section('js')
    <script src="{{ asset('js/backend/user_profile/show_page/show_profile.js') }}"></script>
    <script src="{{ asset('js/backend/user_profile/show_page/show_progress.js') }}"></script>
    <script src="{{ asset('js/backend/user_profile/show_page/show_interactions.js') }}"></script>
@stop
