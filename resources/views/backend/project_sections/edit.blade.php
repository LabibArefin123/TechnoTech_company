@extends('adminlte::page')

@section('title', 'Edit Project')

@section('content')
    <div class="project-form-header">
        <div>
            <div class="project-form-breadcrumb">
                <span>Content Management</span>
                <span>/</span>
                <span>Projects</span>
                <span>/</span>
                <strong>Edit Project</strong>
            </div>

            <h1>Edit Project</h1>
            <p>Update your project information and portfolio settings.</p>
        </div>

        <a href="{{ route('project_sections.index') }}" class="project-back-btn">
            Back to Projects
        </a>
    </div>
    <div class="project-form-wrapper">
        <div class="project-form-intro">
            <div class="project-form-intro-icon">P</div>
            <div>
                <h5>Update Project Information</h5>
                <p>Modify the details of your existing portfolio project.</p>
            </div>
        </div>

        <div class="project-form-card">
            <div class="project-form-card-header">
                <div>
                    <h5>Project Details</h5>
                    <p>Review and update the information below.</p>
                </div>

                <span class="project-edit-reference">
                    Project #{{ $project->id }}
                </span>
            </div>

            <form action="{{ route('project_sections.update', $project->id) }}" method="POST"
                enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="project-form-body">

                    <div class="row g-4">

                        {{-- Project Title --}}
                        <div class="col-md-6">
                            <label for="title" class="project-form-label">
                                Project Title <span>*</span>
                            </label>

                            <input type="text" name="title" id="title"
                                class="form-control project-form-control @error('title') is-invalid @enderror"
                                value="{{ old('title', $project->title) }}" placeholder="Enter project title" required>

                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Category --}}
                        <div class="col-md-6">
                            <label for="category" class="project-form-label">
                                Project Category <span>*</span>
                            </label>

                            <input type="text" name="category" id="category"
                                class="form-control project-form-control @error('category') is-invalid @enderror"
                                value="{{ old('category', $project->category) }}" placeholder="e.g. Web Application"
                                required>

                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Image --}}
                        <div class="col-md-6">
                            <label for="image" class="project-form-label">
                                Replace Project Image
                            </label>

                            <div class="project-upload-box">
                                <input type="file" name="image" id="image"
                                    class="form-control project-file-input @error('image') is-invalid @enderror"
                                    accept="image/*">

                                <small class="project-field-help">
                                    Leave this field empty to keep the current image.
                                </small>
                            </div>

                            @error('image')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror

                            @if ($project->image)
                                <div class="project-current-image">
                                    <span>Current Project Image</span>

                                    <img src="{{ asset($project->image) }}" alt="{{ $project->title }}"
                                        data-global-image="{{ asset($project->image) }}"
                                        data-caption="{{ $project->title }}">
                                </div>
                            @else
                                <div class="project-no-image">
                                    No project image has been uploaded.
                                </div>
                            @endif
                        </div>

                        {{-- Status --}}
                        <div class="col-md-6">
                            <label for="status" class="project-form-label">
                                Publication Status <span>*</span>
                            </label>

                            <select name="status" id="status"
                                class="form-control project-form-control @error('status') is-invalid @enderror" required>

                                <option value="1" {{ old('status', $project->status) == '1' ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="0" {{ old('status', $project->status) == '0' ? 'selected' : '' }}>
                                    Inactive
                                </option>
                            </select>

                            <small class="project-field-help">
                                Choose whether this project should be published.
                            </small>

                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="project-form-footer">
                    <a href="{{ route('project_sections.index') }}" class="project-cancel-btn">
                        Cancel
                    </a>

                    <button type="submit" class="project-submit-btn">
                        Update Project
                    </button>
                </div>
            </form>
        </div>
    </div>
@stop

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/project_page/form_part/form_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/project_page/form_part/form_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/project_page/form_part/form_fields.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/project_page/form_part/form_upload.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/project_page/form_part/form_resp.css') }}">
@stop
