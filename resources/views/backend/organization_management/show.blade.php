@extends('adminlte::page')

@section('title', 'Organization Information')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/show_page/show_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/show_page/show_profile.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/show_page/show_cards.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/show_page/show_details.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/show_page/show_resp.css') }}">
@stop

@section('content')
    <div class="organization-show-header">
        <div class="organization-show-header-content">
            <div class="organization-show-header-icon">
                <i class="fas fa-building"></i>
            </div>

            <div>
                <h1>Organization Details</h1>
                <p>View organization profile, branding and contact information.</p>
            </div>
        </div>

        <div class="organization-show-header-actions">
            <a href="{{ route('organizations.index') }}" class="organization-show-back-btn">
                <i class="fas fa-arrow-left"></i>
                Back to Organizations
            </a>

            <a href="{{ route('organizations.edit', $organization->id) }}" class="organization-show-edit-btn">
                <i class="fas fa-edit"></i>
                Edit Organization
            </a>
        </div>
    </div>
    <div class="organization-show-page">

        {{-- Organization Profile --}}
        <div class="organization-profile-card">

            <div class="organization-profile-top">
                <div class="organization-profile-avatar">
                    <i class="fas fa-building"></i>
                </div>

                <div class="organization-profile-details">
                    <span class="organization-profile-label">
                        ORGANIZATION PROFILE
                    </span>

                    <h2>{{ $organization->name ?: 'Unnamed Organization' }}</h2>

                    <p>
                        <i class="fas fa-map-marker-alt"></i>
                        {{ $organization->organization_location ?: 'Location not provided' }}
                    </p>
                </div>

                <div class="organization-profile-status">
                    <i class="fas fa-check-circle"></i>
                    Organization Record
                </div>
            </div>

            {{-- Organization Logo --}}
            <div class="organization-profile-logo-section">
                <div class="organization-profile-logo-heading">
                    <div>
                        <h6>Organization Branding</h6>
                        <p>Official organization logo and identity.</p>
                    </div>

                    <span class="organization-logo-badge">
                        <i class="fas fa-image"></i>
                        Logo
                    </span>
                </div>

                <div class="organization-profile-logo">

                    @if ($organizationFilePath)

                        @if ($organizationFileType === 'pdf')
                            <div class="organization-show-pdf">
                                <i class="fas fa-file-pdf"></i>
                                <div>
                                    <strong>Organization PDF Document</strong>
                                    <span>PDF file available</span>
                                </div>

                                <a href="{{ $organizationFilePath }}" target="_blank" rel="noopener noreferrer"
                                    class="organization-show-file-btn">
                                    <i class="fas fa-external-link-alt"></i>
                                    View PDF
                                </a>
                            </div>
                        @else
                            <a href="{{ $organizationFilePath }}" target="_blank" rel="noopener noreferrer"
                                class="organization-show-logo-link">
                                <img src="{{ $organizationFilePath }}" alt="{{ $organization->name }} Logo"
                                    class="organization-show-logo">
                            </a>
                        @endif
                    @else
                        <div class="organization-show-no-logo">
                            <i class="fas fa-image"></i>
                            <span>No organization logo available</span>
                        </div>
                    @endif

                </div>

                @if ($organization->organization_logo_name)
                    <div class="organization-logo-caption">
                        <span>Logo Name</span>
                        <strong>{{ $organization->organization_logo_name }}</strong>
                    </div>
                @endif
            </div>

        </div>

        {{-- Information Cards --}}
        <div class="organization-show-grid">

            {{-- Basic Information --}}
            <div class="organization-show-card">
                <div class="organization-show-card-header">
                    <div class="organization-show-card-icon">
                        <i class="fas fa-info-circle"></i>
                    </div>

                    <div>
                        <h5>Basic Information</h5>
                        <p>Organization identity and general details.</p>
                    </div>
                </div>

                <div class="organization-show-card-body">

                    <div class="organization-detail-item">
                        <span>Organization Name</span>
                        <strong>{{ $organization->name ?: 'Not provided' }}</strong>
                    </div>

                    <div class="organization-detail-item">
                        <span>Organization Short Name</span>
                        <strong>{{ $organization->organization_logo_name ?: 'Not provided' }}</strong>
                    </div>

                    <div class="organization-detail-item">
                        <span>Organization Slogan</span>
                        <strong>{{ $organization->organization_slogan ?: 'Not provided' }}</strong>
                    </div>

                    <div class="organization-detail-item">
                        <span>Organization Location</span>
                        <strong>
                            <i class="fas fa-map-marker-alt organization-detail-location-icon"></i>
                            {{ $organization->organization_location ?: 'Not provided' }}
                        </strong>
                    </div>

                </div>
            </div>

            {{-- Contact Information --}}
            <div class="organization-show-card">
                <div class="organization-show-card-header">
                    <div class="organization-show-card-icon contact">
                        <i class="fas fa-address-book"></i>
                    </div>

                    <div>
                        <h5>Contact Information</h5>
                        <p>Organization mobile and landline numbers.</p>
                    </div>
                </div>

                <div class="organization-show-card-body">

                    <div class="organization-detail-item">
                        <span>Mobile Phone 1</span>
                        <strong>
                            <i class="fas fa-mobile-alt organization-contact-icon"></i>
                            {{ $organization->phone_1 ?: 'Not provided' }}
                        </strong>
                    </div>

                    <div class="organization-detail-item">
                        <span>Mobile Phone 2</span>
                        <strong>
                            <i class="fas fa-mobile-alt organization-contact-icon"></i>
                            {{ $organization->phone_2 ?: 'Not provided' }}
                        </strong>
                    </div>

                    <div class="organization-detail-item">
                        <span>Land Phone 1</span>
                        <strong>
                            <i class="fas fa-phone organization-contact-icon"></i>
                            {{ $organization->land_phone_1 ?: 'Not provided' }}
                        </strong>
                    </div>

                    <div class="organization-detail-item">
                        <span>Land Phone 2</span>
                        <strong>
                            <i class="fas fa-phone organization-contact-icon"></i>
                            {{ $organization->land_phone_2 ?: 'Not provided' }}
                        </strong>
                    </div>

                </div>
            </div>

        </div>

        {{-- Bottom Actions --}}
        <div class="organization-show-footer">
            <div>
                <h6>Organization Information</h6>
                <p>Need to make changes to this organization?</p>
            </div>

            <a href="{{ route('organizations.edit', $organization->id) }}" class="organization-show-edit-btn">
                <i class="fas fa-edit"></i>
                Update Organization
            </a>
        </div>

    </div>

@stop
