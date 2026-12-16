@extends('adminlte::page')

@section('title', 'Create Sub Project')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/sub_project_page/form_part/form_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/sub_project_page/form_part/form_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/sub_project_page/form_part/form_fields.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/sub_project_page/form_part/form_upload.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/sub_project_page/form_part/form_responsive.css') }}">
@stop

@section('content')
    <div class="sub-project-form-header create-header">
        <div class="sub-project-form-header-content">
            <div class="sub-project-form-heading">
                <div class="sub-project-form-heading-icon">
                    <i class="fas fa-folder-plus"></i>
                </div>

                <div>
                    <span class="sub-project-form-eyebrow">CONTENT MANAGEMENT</span>
                    <h1>Create Sub Project Gallery</h1>
                    <p>Add project images and organize your gallery content.</p>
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
    <form id="subProjectForm" action="{{ route('sub_project_sections.store') }}" method="POST"
        enctype="multipart/form-data" class="sub-project-form">

        @csrf

        {{-- GENERAL INFORMATION --}}
        <div class="sub-project-form-card">

            <div class="sub-project-form-card-header">
                <div class="sub-project-section-icon">
                    <i class="fas fa-sliders-h"></i>
                </div>

                <div>
                    <h5>Gallery Information</h5>
                    <p>Choose the parent project and publication status.</p>
                </div>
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
                                <option value="">Select a project</option>

                                @foreach ($projects as $id => $title)
                                    <option value="{{ $id }}" {{ old('project_id') == $id ? 'selected' : '' }}>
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
                                <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>
                                    Active - Visible
                                </option>

                                <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>
                                    Hidden - Unpublished
                                </option>
                            </select>
                        </div>

                        @error('is_active')
                            <small class="sub-project-field-error">{{ $message }}</small>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- IMAGE UPLOAD --}}
        <div class="sub-project-form-card">

            <div class="sub-project-form-card-header">
                <div class="sub-project-section-icon upload-section-icon">
                    <i class="fas fa-cloud-upload-alt"></i>
                </div>

                <div>
                    <h5>Gallery Images</h5>
                    <p>Upload multiple images and provide individual titles.</p>
                </div>

                <span class="sub-project-required-badge">Required</span>
            </div>

            <div class="sub-project-form-card-body">

                <div class="sub-project-upload-intro">
                    <div class="sub-project-upload-intro-icon">
                        <i class="fas fa-images"></i>
                    </div>

                    <div>
                        <strong>Select Gallery Images</strong>
                        <p>Choose multiple images or drag and drop them into the upload area.</p>
                    </div>
                </div>

                <label class="sub-project-form-label">
                    Choose Images <span class="required-mark">*</span>
                </label>

                <div class="sub-project-file-input-wrapper">
                    <input type="file" name="image[]" id="imageInput" multiple accept="image/*"
                        class="form-control sub-project-file-input" required>
                </div>

                @error('image')
                    <small class="sub-project-field-error">{{ $message }}</small>
                @enderror

                {{-- Upload Status --}}
                <div id="uploadStage" class="sub-project-upload-stage">
                    <i class="fas fa-clock"></i>
                    <span>Waiting for upload...</span>
                </div>

                {{-- Queue --}}
                <div id="imageQueue" class="sub-project-image-queue"></div>

                {{-- Dynamic Titles --}}
                <div id="dynamicTitles" class="row sub-project-dynamic-titles"></div>

                {{-- Image Preview --}}
                <div id="previewContainer" class="row sub-project-preview-container"></div>

                {{-- Drag and Drop --}}
                <div id="dropZone" class="sub-project-drop-zone">
                    <div class="sub-project-drop-icon">
                        <i class="fas fa-cloud-upload-alt"></i>
                    </div>

                    <h6>Drag & Drop Images Here</h6>
                    <p>Or select images using the upload field above.</p>

                    <span class="sub-project-drop-hint">
                        <i class="fas fa-info-circle"></i>
                        You can upload multiple gallery images.
                    </span>
                </div>

            </div>
        </div>

        {{-- FORM ACTIONS --}}
        <div class="sub-project-form-footer">
            <div class="sub-project-footer-note">
                <i class="fas fa-shield-alt"></i>
                Review your gallery information before saving.
            </div>

            <div class="sub-project-form-actions">
                <a href="{{ route('sub_project_sections.index') }}" class="sub-project-cancel-btn">
                    Cancel
                </a>

                <button type="submit" class="sub-project-submit-btn">
                    <i class="fas fa-save"></i>
                    Save Gallery
                </button>
            </div>
        </div>

    </form>

@stop

@section('js')
    <script src="{{ asset('js/backend/project_page/sub_project/create_page/image-preview.js') }}"></script>
    <script src="{{ asset('js/backend/project_page/sub_project/create_page/image-validation.js') }}"></script>
    <script src="{{ asset('js/backend/project_page/sub_project/create_page/upload-progress.js') }}"></script>
    <script src="{{ asset('js/backend/project_page/sub_project/create_page/image-queue.js') }}"></script>
    <script src="{{ asset('js/backend/project_page/sub_project/create_page/drag-drop.js') }}"></script>
    <script src="{{ asset('js/backend/project_page/sub_project/create_page/unsaved-changes.js') }}"></script>
    <script src="{{ asset('js/backend/project_page/sub_project/create_page/create.js') }}"></script>
@stop
