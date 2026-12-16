@extends('adminlte::page')

@section('title', 'Activity Details')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/key_activity/show_page/show_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/key_activity/show_page/show_overview.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/key_activity/show_page/show_image.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/key_activity/show_page/show_details.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/key_activity/show_page/show_resp.css') }}">
@stop

@section('content')
    <div class="activity-show-header">
        <div class="activity-show-heading">
            <div class="activity-show-heading-icon">
                <i class="fas fa-clipboard-list"></i>
            </div>
            <div>
                <h1>Activity Details</h1>
                <p>View complete information about this key activity.</p>
            </div>
        </div>

        <div class="activity-show-header-actions">
            <a href="{{ route('key_activities.index') }}" class="activity-show-back">
                <i class="fas fa-arrow-left"></i>
                Back
            </a>

            <a href="{{ route('key_activities.edit', $activity->id) }}" class="activity-show-edit">
                <i class="fas fa-edit"></i>
                Edit Activity
            </a>
        </div>
    </div>
    <div class="activity-show-page">

        {{-- Activity Overview --}}
        <div class="activity-overview-card">

            <div class="activity-overview-main">

                <div class="activity-overview-icon">
                    <i class="bi {{ $activity->icon ?: 'bi-lightning-charge' }}"></i>
                </div>

                <div class="activity-overview-content">
                    <span class="activity-overview-label">KEY ACTIVITY</span>

                    <h2>{{ $activity->title }}</h2>

                    <div class="activity-overview-meta">
                        <span>
                            <i class="fas fa-hashtag"></i>
                            Activity ID: {{ $activity->id }}
                        </span>

                        <span>
                            <i class="fas fa-sort-numeric-down"></i>
                            Serial: {{ $activity->serial }}
                        </span>
                    </div>
                </div>

            </div>

            <div class="activity-overview-status">
                @if ($activity->status)
                    <span class="activity-show-status active">
                        <span></span>
                        Active
                    </span>
                @else
                    <span class="activity-show-status inactive">
                        <span></span>
                        Inactive
                    </span>
                @endif
            </div>

        </div>

        <div class="row">

            {{-- Left Column --}}
            <div class="col-lg-5 mb-4">

                <div class="activity-show-card activity-image-card">

                    <div class="activity-show-card-header">
                        <div>
                            <h4>Activity Image</h4>
                            <p>Visual representation of this activity.</p>
                        </div>

                        <i class="fas fa-image"></i>
                    </div>

                    <div class="activity-show-image-wrapper">

                        @if ($activity->image)
                            <img src="{{ asset('uploads/images/welcome_page/key_activities/' . $activity->image) }}"
                                alt="{{ $activity->title }}" class="activity-show-image" data-global-image="{{ asset('uploads/images/welcome_page/key_activities/' . $activity->image) }}"
                                            data-caption="{{ $activity->title }}">
                        @else
                            <div class="activity-show-no-image">
                                <i class="fas fa-image"></i>
                                <h5>No Image Available</h5>
                                <p>This activity does not have an uploaded image.</p>
                            </div>
                        @endif

                    </div>

                    @if ($activity->image)
                        <div class="activity-image-caption">
                            <i class="fas fa-check-circle"></i>
                            Activity image uploaded successfully.
                        </div>
                    @endif

                </div>

                {{-- Icon Information --}}
                <div class="activity-show-card activity-icon-card">

                    <div class="activity-show-card-header">
                        <div>
                            <h4>Icon Information</h4>
                            <p>Bootstrap icon assigned to this activity.</p>
                        </div>
                        <i class="fas fa-icons"></i>
                    </div>

                    <div class="activity-icon-display">

                        <div class="activity-large-icon">
                            <i class="bi {{ $activity->icon ?: 'bi-lightning-charge' }}"></i>
                        </div>

                        <div>
                            <span>Icon Class</span>
                            <strong>{{ $activity->icon ?: 'Not assigned' }}</strong>
                        </div>

                    </div>

                </div>

            </div>

            {{-- Right Column --}}
            <div class="col-lg-7 mb-4">

                <div class="activity-show-card activity-details-card">

                    <div class="activity-show-card-header">
                        <div>
                            <h4>Activity Information</h4>
                            <p>Important details and configuration.</p>
                        </div>
                        <i class="fas fa-info-circle"></i>
                    </div>

                    <div class="activity-details-list">

                        <div class="activity-detail-item">
                            <div class="activity-detail-icon title-icon">
                                <i class="fas fa-heading"></i>
                            </div>

                            <div class="activity-detail-content">
                                <span>Activity Title</span>
                                <strong>{{ $activity->title }}</strong>
                            </div>
                        </div>

                        <div class="activity-detail-item">
                            <div class="activity-detail-icon serial-icon">
                                <i class="fas fa-sort-numeric-down"></i>
                            </div>

                            <div class="activity-detail-content">
                                <span>Display Serial</span>
                                <strong>{{ $activity->serial }}</strong>
                            </div>
                        </div>

                        <div class="activity-detail-item">
                            <div class="activity-detail-icon status-icon">
                                <i class="fas fa-toggle-on"></i>
                            </div>

                            <div class="activity-detail-content">
                                <span>Publication Status</span>

                                <strong>
                                    @if ($activity->status)
                                        <span class="activity-inline-status active">Active</span>
                                    @else
                                        <span class="activity-inline-status inactive">Inactive</span>
                                    @endif
                                </strong>
                            </div>
                        </div>

                        <div class="activity-detail-item">
                            <div class="activity-detail-icon identity-icon">
                                <i class="fas fa-fingerprint"></i>
                            </div>

                            <div class="activity-detail-content">
                                <span>Activity ID</span>
                                <strong>#{{ $activity->id }}</strong>
                            </div>
                        </div>

                    </div>

                </div>

                {{-- Description --}}
                <div class="activity-show-card activity-description-card">

                    <div class="activity-show-card-header">
                        <div>
                            <h4>Activity Description</h4>
                            <p>Detailed information about this activity.</p>
                        </div>

                        <i class="fas fa-align-left"></i>
                    </div>

                    <div class="activity-description-content">
                        @if ($activity->description)
                            <p>{{ $activity->description }}</p>
                        @else
                            <div class="activity-empty-description">
                                <i class="fas fa-file-alt"></i>
                                <span>No description has been provided for this activity.</span>
                            </div>
                        @endif
                    </div>

                </div>

            </div>

        </div>

        {{-- Bottom Action --}}
        <div class="activity-show-bottom">
            <div>
                <i class="fas fa-shield-alt"></i>
                Activity Management
            </div>

            <a href="{{ route('key_activities.edit', $activity->id) }}">
                <i class="fas fa-pen"></i>
                Update Activity
            </a>
        </div>

    </div>

@stop
