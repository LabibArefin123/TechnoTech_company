@extends('adminlte::page')

@section('title', 'Sub Project Details')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/sub_project_page/show_page/show_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/sub_project_page/show_page/show_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/sub_project_page/show_page/show_information.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/sub_project_page/show_page/show_gallery.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/sub_project_page/show_page/show_resp.css') }}">
@stop

@section('content')
    <div class="sub-project-show-header">
        <div class="show-header-content">
            <div class="show-header-icon">
                <i class="fas fa-images"></i>
            </div>

            <div>
                <h3>Sub Project Details</h3>
                <p>View project information and gallery images.</p>
            </div>
        </div>

        <div class="show-header-actions">
            <a href="{{ route('sub_project_sections.index') }}" class="show-back-btn">
                <i class="fas fa-arrow-left"></i>
                Back to Gallery
            </a>

            <a href="{{ route('sub_project_sections.edit', $item->id) }}" class="show-edit-btn">
                <i class="fas fa-edit"></i>
                Edit Gallery
            </a>
        </div>
    </div>
    <div class="sub-project-show-page">
        {{-- Project Information --}}
        <div class="show-information-card">
            <div class="show-card-heading">
                <div class="show-card-heading-icon">
                    <i class="fas fa-folder-open"></i>
                </div>

                <div>
                    <h5>Project Information</h5>
                    <p>Basic details about this project gallery.</p>
                </div>
            </div>

            <div class="show-information-grid">

                <div class="show-information-item">
                    <span class="information-label">
                        <i class="fas fa-project-diagram"></i>
                        Project Name
                    </span>

                    <h6>{{ $item->project->title ?? 'N/A' }}</h6>
                </div>

                <div class="show-information-item">
                    <span class="information-label">
                        <i class="fas fa-toggle-on"></i>
                        Gallery Status
                    </span>

                    <div>
                        @if ($item->is_active)
                            <span class="show-status-badge active">
                                <span></span>
                                Active
                            </span>
                        @else
                            <span class="show-status-badge hidden">
                                <span></span>
                                Hidden
                            </span>
                        @endif
                    </div>
                </div>

                <div class="show-information-item">
                    <span class="information-label">
                        <i class="fas fa-images"></i>
                        Total Gallery Images
                    </span>

                    <h6>{{ $galleryItems->count() }}</h6>
                </div>

            </div>
        </div>

        {{-- Gallery Section --}}
        <div class="show-gallery-card">

            <div class="show-gallery-header">
                <div class="show-card-heading">
                    <div class="show-card-heading-icon gallery-heading-icon">
                        <i class="fas fa-photo-video"></i>
                    </div>

                    <div>
                        <h5>Gallery Collection</h5>
                        <p>All images associated with this project.</p>
                    </div>
                </div>

                <span class="gallery-count">
                    {{ $galleryItems->count() }} Images
                </span>
            </div>

            @if ($galleryItems->isNotEmpty())

                <div class="show-gallery-grid">

                    @foreach ($galleryItems as $gallery)
                        <div class="show-gallery-item">

                            <div class="show-gallery-image-wrapper">

                                <img src="{{ asset($gallery->image) }}"
                                    alt="{{ $gallery->title ?: 'Project Gallery Image' }}" class="show-gallery-image"
                                    data-global-image="{{ asset($gallery->image) }}"
                                    data-caption="{{ $gallery->title ?: 'Project Gallery Image' }}" loading="lazy">

                                <div class="show-gallery-overlay">
                                    <span>
                                        <i class="fas fa-expand-alt"></i>
                                        View Image
                                    </span>
                                </div>

                            </div>

                            <div class="show-gallery-item-content">
                                <span class="gallery-item-number">
                                    IMAGE {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                </span>

                                <h6>
                                    {{ $gallery->title ?: 'Untitled Image' }}
                                </h6>
                            </div>

                        </div>
                    @endforeach

                </div>
            @else
                <div class="show-gallery-empty">
                    <div class="empty-gallery-icon">
                        <i class="far fa-images"></i>
                    </div>

                    <h5>No Gallery Images Found</h5>

                    <p>This project gallery does not have any images yet.</p>

                    <a href="{{ route('sub_project_sections.edit', $item->id) }}">
                        <i class="fas fa-plus"></i>
                        Add Gallery Images
                    </a>
                </div>

            @endif

        </div>

        {{-- Bottom Actions --}}
        <div class="show-bottom-actions">
            <a href="{{ route('sub_project_sections.index') }}" class="show-bottom-back">
                <i class="fas fa-arrow-left"></i>
                Back to Gallery
            </a>

            <a href="{{ route('sub_project_sections.edit', $item->id) }}" class="show-bottom-edit">
                <i class="fas fa-edit"></i>
                Update Gallery
            </a>
        </div>

    </div>

@stop
