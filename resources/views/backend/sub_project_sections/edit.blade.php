@extends('adminlte::page')

@section('title', 'Edit Sub Project')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/sub_project_page/form_part/form_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/sub_project_page/form_part/form_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/sub_project_page/form_part/form_fields.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/sub_project_page/form_part/form_upload.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/sub_project_page/form_part/form_responsive.css') }}">
@stop

@section('content')
    <div class="sub-project-form-header edit-header">
        <div class="sub-project-form-header-content">
            <div class="sub-project-form-heading">
                <div class="sub-project-form-heading-icon">
                    <i class="fas fa-edit"></i>
                </div>

                <div>
                    <span class="sub-project-form-eyebrow">CONTENT MANAGEMENT</span>
                    <h1>Edit Sub Project Gallery</h1>
                    <p>Update gallery information, titles and existing images.</p>
                </div>
            </div>

            <a href="{{ route('sub_project_sections.index') }}" class="sub-project-back-btn">
                <i class="fas fa-arrow-left"></i>
                Back to Sub Projects
            </a>
        </div>

        <div class="sub-project-form-header-decoration">
            <i class="fas fa-images"></i>
        </div>
    </div>
    <form id="subProjectEditForm" action="{{ route('sub_project_sections.update', $item->id) }}" method="POST"
        enctype="multipart/form-data" class="sub-project-form">

        @csrf
        @method('PUT')

        {{-- GENERAL INFORMATION --}}
        <div class="sub-project-form-card">

            <div class="sub-project-form-card-header">
                <div class="sub-project-section-icon">
                    <i class="fas fa-sliders-h"></i>
                </div>

                <div>
                    <h5>Gallery Information</h5>
                    <p>Update the parent project and publication status.</p>
                </div>

                <span class="sub-project-edit-badge">
                    <i class="fas fa-pen"></i>
                    Editing
                </span>
            </div>

            <div class="sub-project-form-card-body">
                <div class="row">

                    <div class="col-md-6 mb-4">
                        <label class="sub-project-form-label">
                            Project <span class="required-mark">*</span>
                        </label>

                        <div class="sub-project-input-wrapper">
                            <i class="fas fa-folder input-icon"></i>

                            <select name="project_id" class="form-control sub-project-form-control" required>
                                @foreach ($projects as $id => $title)
                                    <option value="{{ $id }}"
                                        {{ old('project_id', $item->project_id) == $id ? 'selected' : '' }}>
                                        {{ $title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        @error('project_id')
                            <small class="sub-project-field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="sub-project-form-label">
                            Publication Status
                        </label>

                        <div class="sub-project-input-wrapper">
                            <i class="fas fa-toggle-on input-icon"></i>

                            <select name="is_active" class="form-control sub-project-form-control">
                                <option value="1" {{ old('is_active', $item->is_active) == '1' ? 'selected' : '' }}>
                                    Active - Visible
                                </option>

                                <option value="0" {{ old('is_active', $item->is_active) == '0' ? 'selected' : '' }}>
                                    Hidden - Unpublished
                                </option>
                            </select>
                        </div>

                        @error('is_active')
                            <small class="sub-project-field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-12 mb-4">
                        <label class="sub-project-form-label">Image Title</label>

                        <div class="sub-project-input-wrapper">
                            <i class="fas fa-heading input-icon"></i>

                            <input type="text" name="title" value="{{ old('title', $item->title) }}"
                                class="form-control sub-project-form-control" placeholder="Enter image title">
                        </div>

                        @error('title')
                            <small class="sub-project-field-error">{{ $message }}</small>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- REPLACE CURRENT IMAGE --}}
        <div class="sub-project-form-card">

            <div class="sub-project-form-card-header">
                <div class="sub-project-section-icon upload-section-icon">
                    <i class="fas fa-sync-alt"></i>
                </div>

                <div>
                    <h5>Replace Current Image</h5>
                    <p>Optionally upload a new image for this gallery record.</p>
                </div>
            </div>

            <div class="sub-project-form-card-body">

                <div class="sub-project-file-input-wrapper">
                    <input type="file" name="image" id="imageInput" accept="image/*"
                        class="form-control sub-project-file-input">
                </div>

                @error('image')
                    <small class="sub-project-field-error">{{ $message }}</small>
                @enderror

                <div id="uploadStage" class="sub-project-upload-stage">
                    <i class="fas fa-clock"></i>
                    <span>Waiting for upload...</span>
                </div>

                <div id="imageQueue" class="sub-project-image-queue"></div>

            </div>
        </div>

        {{-- EXISTING GALLERY --}}
        <div class="sub-project-form-card">

            <div class="sub-project-form-card-header">
                <div class="sub-project-section-icon existing-section-icon">
                    <i class="fas fa-photo-video"></i>
                </div>

                <div>
                    <h5>Existing Gallery Images</h5>
                    <p>Update individual image titles or replace existing gallery images.</p>
                </div>

                <span class="sub-project-gallery-count">
                    {{ $galleryItems->count() }} Images
                </span>
            </div>

            <div class="sub-project-form-card-body">

                <div class="row">

                    @forelse ($galleryItems as $gallery)
                        <div class="col-xl-3 col-md-4 col-sm-6 mb-4">

                            <div class="sub-project-existing-card">

                                <div class="sub-project-existing-image-wrapper">
                                    <img src="{{ asset($gallery->image) }}" id="preview_{{ $gallery->id }}"
                                        alt="{{ $gallery->title ?: 'Gallery image' }}" class="sub-project-existing-image"
                                        data-global-image="{{ asset($gallery->image) }}"
                                        data-caption="{{ $gallery->title ?: 'Sub Project Gallery Image' }}" loading="lazy"
                                        title="Click to view image">

                                    <span class="sub-project-image-number">
                                        #{{ $loop->iteration }}
                                    </span>
                                </div>

                                <div class="sub-project-existing-card-body">

                                    <label class="sub-project-form-label">
                                        Image Title
                                    </label>

                                    <input type="text" name="titles[{{ $gallery->id }}]"
                                        value="{{ old('titles.' . $gallery->id, $gallery->title) }}"
                                        class="form-control sub-project-form-control mb-3"
                                        placeholder="Enter image title">

                                    <label class="sub-project-form-label">
                                        Replace Image
                                    </label>

                                    <input type="file" name="images[{{ $gallery->id }}]" accept="image/*"
                                        class="form-control sub-project-file-input replaceImage"
                                        data-preview="preview_{{ $gallery->id }}">

                                </div>

                            </div>

                        </div>
                    @empty
                        <div class="col-12">
                            <div class="sub-project-no-existing-images">
                                <i class="fas fa-images"></i>
                                <strong>No Existing Gallery Images</strong>
                                <span>You can add new images using the upload area below.</span>
                            </div>
                        </div>
                    @endforelse

                </div>

            </div>
        </div>

        {{-- ADD NEW IMAGES --}}
        <div class="sub-project-form-card">

            <div class="sub-project-form-card-header">
                <div class="sub-project-section-icon upload-section-icon">
                    <i class="fas fa-cloud-upload-alt"></i>
                </div>

                <div>
                    <h5>Add New Gallery Images</h5>
                    <p>Upload additional images to this project gallery.</p>
                </div>
            </div>

            <div class="sub-project-form-card-body">

                <div class="sub-project-upload-intro">
                    <div class="sub-project-upload-intro-icon">
                        <i class="fas fa-images"></i>
                    </div>

                    <div>
                        <strong>Upload Additional Images</strong>
                        <p>New images will be added alongside the existing gallery.</p>
                    </div>
                </div>

                <div id="dropZone" class="sub-project-drop-zone">
                    <div class="sub-project-drop-icon">
                        <i class="fas fa-cloud-upload-alt"></i>
                    </div>

                    <h6>Drag & Drop New Images Here</h6>
                    <p>Or use the upload field above to select images.</p>

                    <span class="sub-project-drop-hint">
                        <i class="fas fa-info-circle"></i>
                        Additional gallery images can be uploaded here.
                    </span>
                </div>

            </div>
        </div>

        {{-- FORM ACTIONS --}}
        <div class="sub-project-form-footer">
            <div class="sub-project-footer-note">
                <i class="fas fa-shield-alt"></i>
                Your existing gallery will remain unless you replace its images.
            </div>

            <div class="sub-project-form-actions">
                <a href="{{ route('sub_project_sections.index') }}" class="sub-project-cancel-btn">
                    Cancel
                </a>

                <button type="submit" class="sub-project-submit-btn edit-submit-btn">
                    <i class="fas fa-save"></i>
                    Update Gallery
                </button>
            </div>
        </div>

    </form>

@stop

@section('js')
    <script src="{{ asset('js/backend/project_page/sub_project/edit_page/image-preview.js') }}"></script>
    <script src="{{ asset('js/backend/project_page/sub_project/edit_page/image-validation.js') }}"></script>
    <script src="{{ asset('js/backend/project_page/sub_project/edit_page/upload-progress.js') }}"></script>
    <script src="{{ asset('js/backend/project_page/sub_project/edit_page/image-queue.js') }}"></script>
    <script src="{{ asset('js/backend/project_page/sub_project/edit_page/drag-drop.js') }}"></script>
    <script src="{{ asset('js/backend/project_page/sub_project/edit_page/unsaved-changes.js') }}"></script>
    <script src="{{ asset('js/backend/project_page/sub_project/edit_page/edit.js') }}"></script>
@stop
