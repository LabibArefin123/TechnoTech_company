@extends('adminlte::page')

@section('title', 'View Project')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/project_page/show_page/show_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/project_page/show_page/show_overview.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/project_page/show_page/show_details.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/project_page/show_page/show_resp.css') }}">
@stop


@section('content')
    <div class="project-show-header">
        <div>
            <div class="project-show-breadcrumb">
                <span>Content Management</span>
                <span>/</span>
                <span>Projects</span>
                <span>/</span>
                <strong>Project Details</strong>
            </div>

            <h1>Project Details</h1>
            <p>View and review your portfolio project information.</p>
        </div>

        <div class="project-show-header-actions">
            <a href="{{ route('project_sections.index') }}" class="project-show-back-btn">
                Back to Projects
            </a>

            <a href="{{ route('project_sections.edit', $project->id) }}" class="project-show-edit-btn">
                Edit Project
            </a>
        </div>
    </div>
    <div class="project-show-wrapper">

        {{-- Project Overview --}}
        <div class="project-show-overview">
            <div class="project-show-overview-left">
                <div class="project-show-avatar">P</div>

                <div>
                    <span class="project-show-overline">PROJECT OVERVIEW</span>
                    <h4>{{ $project->title }}</h4>
                    <p>Project Reference #{{ $project->id }}</p>
                </div>
            </div>

            <div class="project-show-overview-status">
                @if ($project->status)
                    <span class="project-show-status active">
                        <span class="status-dot"></span>
                        Active Project
                    </span>
                @else
                    <span class="project-show-status inactive">
                        <span class="status-dot"></span>
                        Inactive Project
                    </span>
                @endif
            </div>
        </div>

        {{-- Project Details --}}
        <div class="project-show-grid">

            {{-- Project Image --}}
            <div class="project-show-image-card">

                <div class="project-show-card-header">
                    <div>
                        <h5>Project Preview</h5>
                        <p>Uploaded project thumbnail and visual representation.</p>
                    </div>
                </div>

                <div class="project-show-image-body">
                    @if ($project->image)
                        <img src="{{ asset($project->image) }}" alt="{{ $project->title }}"
                            data-global-image="{{ asset($project->image) }}" data-caption="{{ $project->title }}"
                            class="project-show-image">
                    @else
                        <div class="project-show-image-placeholder">
                            <span>No Project Image</span>
                            <small>An image has not been uploaded for this project.</small>
                        </div>
                    @endif
                </div>

            </div>

            {{-- Project Information --}}
            <div class="project-show-information-card">

                <div class="project-show-card-header">
                    <div>
                        <h5>Project Information</h5>
                        <p>Basic information about this project.</p>
                    </div>
                </div>

                <div class="project-show-information-body">

                    <div class="project-show-detail-item">
                        <span class="project-show-detail-label">
                            Project Title
                        </span>

                        <strong>{{ $project->title }}</strong>
                    </div>

                    <div class="project-show-detail-item">
                        <span class="project-show-detail-label">
                            Project Category
                        </span>

                        <strong>
                            {{ $project->category ?: 'Uncategorized' }}
                        </strong>
                    </div>

                    <div class="project-show-detail-item">
                        <span class="project-show-detail-label">
                            Project Status
                        </span>

                        @if ($project->status)
                            <span class="project-show-status active">
                                <span class="status-dot"></span>
                                Active
                            </span>
                        @else
                            <span class="project-show-status inactive">
                                <span class="status-dot"></span>
                                Inactive
                            </span>
                        @endif
                    </div>

                    <div class="project-show-detail-item">
                        <span class="project-show-detail-label">
                            Project ID
                        </span>

                        <strong>#{{ $project->id }}</strong>
                    </div>

                </div>

            </div>

        </div>

        {{-- Bottom Action --}}
        <div class="project-show-footer">
            <div>
                <h6>Want to make changes?</h6>
                <p>Update the project information whenever necessary.</p>
            </div>

            <a href="{{ route('project_sections.edit', $project->id) }}" class="project-show-edit-btn">
                Edit Project Details
            </a>
        </div>

    </div>

@stop
