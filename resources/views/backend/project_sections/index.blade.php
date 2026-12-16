@extends('adminlte::page')

@section('title', 'Projects')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/project_page/index_page/index_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/project_page/index_page/index_overview.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/project_page/index_page/index_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/project_page/index_page/index_responsive.css') }}">
@stop

@section('content')
    <div class="project-header">
        <div class="project-header-content">
            <div class="project-breadcrumb">
                <span>Content Management</span>
                <span class="breadcrumb-divider">/</span>
                <span>Projects</span>
            </div>

            <h1>Projects Management</h1>
            <p>Manage, organize and maintain your portfolio projects.</p>
        </div>

        <div class="project-header-action">
            <a href="{{ route('project_sections.create') }}" class="project-add-btn">
                <span>+ Add New Project</span>
            </a>
        </div>
    </div>
    <div class="project-index-wrapper">
        {{-- Overview Header --}}
        <div class="project-overview">
            <div class="project-overview-info">
                <div class="project-overview-icon">P</div>
                <div>
                    <h5>All Projects</h5>
                    <p>View and manage all your portfolio projects from here.</p>
                </div>
            </div>

            <div class="project-overview-count">
                <span>Total Projects</span>
                <strong>{{ $projects->count() }}</strong>
            </div>
        </div>

        {{-- Projects Table --}}
        <div class="project-table-card">

            <div class="project-table-header">
                <div>
                    <h5>Project Directory</h5>
                    <p>A complete list of your published and unpublished projects.</p>
                </div>
            </div>

            <div class="project-table-container">
                <table class="table project-table" id="dataTables">
                    <thead>
                        <tr>
                            <th width="65">#</th>
                            <th width="120">Preview</th>
                            <th>Project Information</th>
                            <th>Category</th>
                            <th width="120">Status</th>
                            <th width="190">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($projects as $key => $project)
                            <tr>
                                <td class="project-number">
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    <div class="project-image-wrapper">
                                        @if ($project->image)
                                            <img src="{{ asset($project->image) }}" alt="{{ $project->title }}"
                                                data-global-image="{{ asset($project->image) }}"
                                                data-caption="{{ $project->title }}" class="project-thumbnail">
                                        @else
                                            <div class="project-image-placeholder">
                                                No Image
                                            </div>
                                        @endif
                                    </div>
                                </td>

                                <td>
                                    <div class="project-title-info">
                                        <strong>{{ $project->title }}</strong>
                                        <span>Project #{{ $project->id }}</span>
                                    </div>
                                </td>

                                <td>
                                    <span class="project-category">
                                        {{ $project->category ?: 'Uncategorized' }}
                                    </span>
                                </td>

                                <td>
                                    @if ($project->status)
                                        <span class="project-status active">
                                            <span class="status-dot"></span>
                                            Active
                                        </span>
                                    @else
                                        <span class="project-status inactive">
                                            <span class="status-dot"></span>
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="project-action-group">

                                        <a href="{{ route('project_sections.show', $project->id) }}"
                                            class="project-action-btn view-btn">
                                            View
                                        </a>

                                        <a href="{{ route('project_sections.edit', $project->id) }}"
                                            class="project-action-btn edit-btn">
                                            Edit
                                        </a>

                                        <form action="{{ route('project_sections.destroy', $project->id) }}" method="POST"
                                            class="project-delete-form">

                                            @csrf
                                            @method('DELETE')

                                            <button type="button" class="project-action-btn delete-btn delete-confirm">
                                                Delete
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        </div>

    </div>

@stop


@section('js')
    <script src="{{ asset('js/backend/project_page/index_page/project_delete.js') }}"></script>
@stop
