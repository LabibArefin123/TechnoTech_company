@extends('adminlte::page')

@section('title', 'View About Section')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/about_page/show_page/show_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/about_page/show_page/show_overview.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/about_page/show_page/show_content.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/about_page/show_page/show_gallery.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/about_page/show_page/show_resp.css') }}">
@stop

@section('content')
    <div class="about-show-heading">
        <div>
            <span class="about-show-eyebrow">CONTENT MANAGEMENT</span>
            <h3>About Section Details</h3>
            <p>View the complete information and content of this section.</p>
        </div>

        <div class="about-show-header-actions">
            <a href="{{ route('about_sections.index') }}" class="about-show-back-btn">
                <i class="fas fa-arrow-left"></i>
                Back to List
            </a>

            <a href="{{ route('about_sections.edit', $about->id) }}" class="about-show-edit-btn">
                <i class="fas fa-edit"></i>
                Edit Section
            </a>
        </div>
    </div>
    <div class="about-show-page">
        {{-- Overview --}}
        <div class="about-show-overview">
            <div class="about-overview-main">
                <div class="about-overview-icon">
                    <i class="fas fa-layer-group"></i>
                </div>

                <div class="about-overview-info">
                    <span class="about-overview-label">ABOUT SECTION</span>
                    <h2>{{ $about->title }}</h2>

                    @if ($about->tagline)
                        <p>{{ $about->tagline }}</p>
                    @else
                        <p class="about-empty-text">No tagline provided.</p>
                    @endif
                </div>
            </div>

            <div class="about-overview-status">
                <span class="about-status-label">Publishing Status</span>

                @if ($about->status == 1)
                    <span class="about-status-badge active">
                        <i class="fas fa-check-circle"></i>
                        Active
                    </span>
                @else
                    <span class="about-status-badge inactive">
                        <i class="fas fa-pause-circle"></i>
                        Inactive
                    </span>
                @endif
            </div>
        </div>

        {{-- Description --}}
        <div class="about-show-card">
            <div class="about-show-card-heading">
                <div class="about-show-card-icon description-icon">
                    <i class="fas fa-align-left"></i>
                </div>

                <div>
                    <h5>About Description</h5>
                    <p>Introduction and detailed information about the organization.</p>
                </div>
            </div>

            <div class="about-show-card-body">
                @if ($about->paragraph_1 || $about->paragraph_2 || $about->paragraph_3)
                    <div class="about-description-content">

                        @if ($about->paragraph_1)
                            <div class="about-description-item">
                                <span class="about-paragraph-number">01</span>
                                <div class="about-description-text">
                                    {!! nl2br(e($about->paragraph_1)) !!}
                                </div>
                            </div>
                        @endif

                        @if ($about->paragraph_2)
                            <div class="about-description-item">
                                <span class="about-paragraph-number">02</span>
                                <div class="about-description-text">
                                    {!! nl2br(e($about->paragraph_2)) !!}
                                </div>
                            </div>
                        @endif

                        @if ($about->paragraph_3)
                            <div class="about-description-item">
                                <span class="about-paragraph-number">03</span>
                                <div class="about-description-text">
                                    {!! nl2br(e($about->paragraph_3)) !!}
                                </div>
                            </div>
                        @endif

                    </div>
                @else
                    <div class="about-show-empty">
                        <i class="fas fa-file-alt"></i>
                        <span>No description content has been added.</span>
                    </div>
                @endif
            </div>
        </div>

        {{-- Mission & Vision --}}
        <div class="row about-purpose-row">

            <div class="col-lg-6">
                <div class="about-purpose-card mission-card">
                    <div class="about-purpose-heading">
                        <div class="about-purpose-icon">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <span>OUR MISSION</span>
                    </div>

                    <h4>
                        {{ $about->mission_title ?: 'Mission' }}
                    </h4>

                    <p>
                        {{ $about->mission_text ?: 'No mission description has been provided.' }}
                    </p>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="about-purpose-card vision-card">
                    <div class="about-purpose-heading">
                        <div class="about-purpose-icon">
                            <i class="fas fa-eye"></i>
                        </div>
                        <span>OUR VISION</span>
                    </div>

                    <h4>
                        {{ $about->vision_title ?: 'Vision' }}
                    </h4>

                    <p>
                        {{ $about->vision_text ?: 'No vision description has been provided.' }}
                    </p>
                </div>
            </div>

        </div>

        {{-- Image Gallery --}}
        <div class="about-show-card">
            <div class="about-show-card-heading">
                <div class="about-show-card-icon gallery-icon">
                    <i class="fas fa-images"></i>
                </div>

                <div>
                    <h5>Image Gallery</h5>
                    <p>Images associated with this about section.</p>
                </div>
            </div>

            <div class="about-show-card-body">
                <div class="row about-gallery-row">

                    <div class="col-lg-6">
                        <div class="about-gallery-item">
                            <div class="about-gallery-image">
                                @if ($about->image_1)
                                    <a href="{{ asset($about->image_1) }}">
                                        <img src="{{ asset($about->image_1) }}" data-global-image="{{ asset($about->image_1) }}"
                                            data-caption="{{ $about->image_1 }}" alt="About Section Image 1">
                                    </a>
                                @else
                                    <div class="about-gallery-empty">
                                        <i class="fas fa-image"></i>
                                        <span>No image available</span>
                                    </div>
                                @endif
                            </div>

                            <div class="about-gallery-caption">
                                <span>IMAGE 01</span>
                                <strong>First Section Image</strong>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="about-gallery-item">
                            <div class="about-gallery-image">
                                @if ($about->image_2)
                                    <a href="{{ asset($about->image_2) }}">
                                        <img src="{{ asset($about->image_2) }}" data-global-image="{{ asset($about->image_2) }}"
                                            data-caption="{{ $about->image_2 }}" alt="About Section Image 2">
                                    </a>
                                @else
                                    <div class="about-gallery-empty">
                                        <i class="fas fa-image"></i>
                                        <span>No image available</span>
                                    </div>
                                @endif
                            </div>

                            <div class="about-gallery-caption">
                                <span>IMAGE 02</span>
                                <strong>Second Section Image</strong>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- Bottom Actions --}}
        <div class="about-show-bottom-actions">
            <a href="{{ route('about_sections.index') }}" class="about-bottom-back">
                <i class="fas fa-arrow-left"></i>
                Back to About Sections
            </a>

            <a href="{{ route('about_sections.edit', $about->id) }}" class="about-bottom-edit">
                <i class="fas fa-edit"></i>
                Update About Section
            </a>
        </div>
    </div>
@stop
