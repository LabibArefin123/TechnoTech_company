@extends('adminlte::page')

@section('title', 'Sub Project Management')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/sub_project_page/index_page/index_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/sub_project_page/index_page/index_stats.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/sub_project_page/index_page/index_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/sub_project_page/index_page/index_gallery.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/sub_project_page/index_page/index_resp.css') }}">
@stop

@section('content')
    <div class="sub-project-header">
        <div class="sub-project-header-content">
            <div class="sub-project-heading">
                <div class="sub-project-heading-icon">
                    <i class="fas fa-layer-group"></i>
                </div>

                <div>
                    <span class="sub-project-eyebrow">CONTENT MANAGEMENT</span>
                    <h1>Sub Project Management</h1>
                    <p>Manage project galleries, images and their content.</p>
                </div>
            </div>

            <div class="sub-project-header-actions">
                <a href="{{ route('sub_project_sections.create') }}" class="sub-project-add-btn">
                    <i class="fas fa-plus"></i>
                    <span>Add Sub Project</span>
                </a>
            </div>
        </div>

        <div class="sub-project-header-decoration">
            <i class="fas fa-images"></i>
        </div>
    </div>
    {{-- STATISTICS --}}
    <div class="sub-project-stats-grid">

        <div class="sub-project-stat-card">
            <div class="sub-project-stat-icon stat-icon-blue">
                <i class="fas fa-folder-open"></i>
            </div>
            <div class="sub-project-stat-info">
                <span>Total Projects</span>
                <h3>{{ $totalGroups }}</h3>
                <small>Project gallery groups</small>
            </div>
        </div>

        <div class="sub-project-stat-card">
            <div class="sub-project-stat-icon stat-icon-purple">
                <i class="fas fa-images"></i>
            </div>
            <div class="sub-project-stat-info">
                <span>Total Images</span>
                <h3>{{ $totalImages }}</h3>
                <small>Gallery images available</small>
            </div>
        </div>

        <div class="sub-project-stat-card">
            <div class="sub-project-stat-icon stat-icon-green">
                <i class="fas fa-eye"></i>
            </div>
            <div class="sub-project-stat-info">
                <span>Active Groups</span>
                <h3>{{ $activeGroups }}</h3>
                <small>Visible project galleries</small>
            </div>
        </div>

        <div class="sub-project-stat-card">
            <div class="sub-project-stat-icon stat-icon-orange">
                <i class="fas fa-eye-slash"></i>
            </div>
            <div class="sub-project-stat-info">
                <span>Hidden Groups</span>
                <h3>{{ $hiddenGroups }}</h3>
                <small>Currently unpublished</small>
            </div>
        </div>

    </div>

    {{-- MAIN TABLE CARD --}}
    <div class="sub-project-table-card">

        <div class="sub-project-table-header">
            <div>
                <h5>
                    <i class="fas fa-list-ul"></i>
                    Project Gallery Records
                </h5>
                <p>Browse and manage grouped sub project galleries.</p>
            </div>

            <div class="sub-project-record-count">
                <i class="fas fa-database"></i>
                {{ $totalGroups }} Groups
            </div>
        </div>

        <div class="sub-project-table-body">
            <div class="table-responsive">

                <table class="table sub-project-table" id="dataTables">
                    <thead>
                        <tr>
                            <th class="column-number">#</th>
                            <th>Project</th>
                            <th>Gallery Preview</th>
                            <th>Image Titles</th>
                            <th>Status</th>
                            <th class="column-actions">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($data as $group)
                            <tr>
                                <td class="column-number">
                                    <span class="sub-project-row-number">
                                        {{ $loop->iteration }}
                                    </span>
                                </td>

                                {{-- PROJECT --}}
                                <td>
                                    <div class="sub-project-project-info">
                                        <div class="sub-project-project-icon">
                                            <i class="fas fa-folder"></i>
                                        </div>

                                        <div class="sub-project-project-name">
                                            <strong>{{ $group['project_title'] }}</strong>
                                            <small>Project Gallery</small>
                                        </div>
                                    </div>
                                </td>

                                {{-- IMAGE GALLERY --}}
                                <td>
                                    <div class="sub-project-gallery">

                                        @forelse ($group['images'] as $image)
                                            <img src="{{ $image['url'] }}" alt="{{ $image['caption'] }}"
                                                class="sub-project-gallery-image" data-global-image="{{ $image['url'] }}"
                                                data-caption="{{ $group['project_title'] }} - {{ $image['caption'] }}"
                                                title="View image" loading="lazy">
                                        @empty
                                            <div class="sub-project-empty-gallery">
                                                <i class="fas fa-image"></i>
                                                No Images
                                            </div>
                                        @endforelse

                                    </div>

                                    <div class="sub-project-gallery-meta">
                                        <span>
                                            <i class="fas fa-images"></i>
                                            {{ min(5, $group['total_count']) }}
                                            of {{ $group['total_count'] }} images
                                        </span>
                                    </div>
                                </td>

                                {{-- TITLES --}}
                                <td>
                                    <div class="sub-project-title-list">
                                        @foreach ($group['titles'] as $title)
                                            <div class="sub-project-title-item">
                                                <i class="fas fa-circle"></i>
                                                <span>{{ $title }}</span>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="sub-project-title-count">
                                        {{ $group['total_count'] }} total titles
                                    </div>
                                </td>

                                {{-- STATUS --}}
                                <td>
                                    @if ($group['is_active'])
                                        <span class="sub-project-status status-active">
                                            <span></span>
                                            Active
                                        </span>
                                    @else
                                        <span class="sub-project-status status-hidden">
                                            <span></span>
                                            Hidden
                                        </span>
                                    @endif
                                </td>

                                {{-- ACTIONS --}}
                                <td>
                                    <div class="sub-project-actions">

                                        <a href="{{ route('sub_project_sections.show', $group['id']) }}"
                                            class="sub-project-action-btn action-view" title="View Details">
                                            View
                                        </a>

                                        <a href="{{ route('sub_project_sections.edit', $group['id']) }}"
                                            class="sub-project-action-btn action-edit" title="Edit Gallery">
                                            Edit
                                        </a>

                                        <form action="{{ route('sub_project_sections.destroy', $group['id']) }}"
                                            method="POST" class="js-delete-confirm d-inline"
                                            data-confirm-title="Delete Project?"
                                            data-confirm-message="Are you sure you want to delete this project? This action cannot be undone."
                                            data-confirm-button="Yes, Delete">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="sub-project-action-btn action-delete"
                                                title="Delete Gallery">
                                                Delete
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="sub-project-empty-state">
                                        <div class="sub-project-empty-icon">
                                            <i class="fas fa-images"></i>
                                        </div>
                                        <h5>No Sub Projects Found</h5>
                                        <p>Start by adding your first sub project gallery.</p>

                                        <a href="{{ route('sub_project_sections.create') }}" class="sub-project-add-btn">
                                            <i class="fas fa-plus"></i>
                                            Add Sub Project
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>
        </div>

    </div>

@stop
