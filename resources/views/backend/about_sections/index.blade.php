@extends('adminlte::page')

@section('title', 'About Sections')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/about_page/index_page/index_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/about_page/index_page/index_summary.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/about_page/index_page/index_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/about_page/index_page/index_actions.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/about_page/index_page/index_resp.css') }}">
@stop

@section('content')
    <div class="about-index-header">
        <div class="about-header-content">
            <div class="about-header-icon">
                <i class="fas fa-address-card"></i>
            </div>

            <div>
                <h1>About Sections</h1>
                <p>Manage your website's about section content and appearance.</p>
            </div>
        </div>

        <a href="{{ route('about_sections.create') }}" class="about-add-btn">
            <i class="fas fa-plus"></i>
            <span>Add About Section</span>
        </a>
    </div>
    <div class="about-index-page">

        {{-- Summary Cards --}}
        <div class="about-summary-grid">

            <div class="about-summary-card">
                <div class="about-summary-icon total">
                    <i class="fas fa-layer-group"></i>
                </div>
                <div>
                    <span>Total Sections</span>
                    <h3>{{ $abouts->count() }}</h3>
                </div>
            </div>

            <div class="about-summary-card">
                <div class="about-summary-icon active">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <span>Active Sections</span>
                    <h3>{{ $abouts->where('status', 1)->count() }}</h3>
                </div>
            </div>

            <div class="about-summary-card">
                <div class="about-summary-icon inactive">
                    <i class="fas fa-pause-circle"></i>
                </div>
                <div>
                    <span>Inactive Sections</span>
                    <h3>{{ $abouts->where('status', 0)->count() }}</h3>
                </div>
            </div>

        </div>

        {{-- About Sections Table --}}
        <div class="about-table-card">

            <div class="about-table-header">
                <div>
                    <h4>About Section Records</h4>
                    <p>View and manage all your about section entries.</p>
                </div>

                <div class="about-record-count">
                    <i class="fas fa-list-ul"></i>
                    {{ $abouts->count() }} Records
                </div>
            </div>

            <div class="about-table-responsive">

                <table class="table about-index-table">

                    <thead>
                        <tr>
                            <th class="text-center">#</th>
                            <th>Section Information</th>
                            <th>Tagline</th>
                            <th class="text-center">Image Gallery</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($abouts as $key => $about)
                            <tr>

                                <td class="text-center">
                                    <span class="about-row-number">
                                        {{ $loop->iteration }}
                                    </span>
                                </td>

                                <td>
                                    <div class="about-section-info">
                                        <strong>{{ $about->title }}</strong>
                                        <small>Section #{{ $about->id }}</small>
                                    </div>
                                </td>

                                <td>
                                    <div class="about-tagline">
                                        @if ($about->tagline)
                                            {{ $about->tagline }}
                                        @else
                                            <span class="about-no-value">No tagline provided</span>
                                        @endif
                                    </div>
                                </td>

                                <td>
                                    <div class="about-image-gallery">
                                        @if ($about->image_1)
                                            <div class="about-image-item">
                                                <img src="{{ asset($about->image_1) }}"
                                                    data-global-image="{{ asset($about->image_1) }}"
                                                    data-caption="{{ $about->image_1 }}" alt="About image 1"
                                                    title="Image 1">
                                                <span>01</span>
                                            </div>
                                        @else
                                            <div class="about-image-placeholder">
                                                <i class="fas fa-image"></i>
                                            </div>
                                        @endif

                                        @if ($about->image_2)
                                            <div class="about-image-item">
                                                <img src="{{ asset($about->image_2) }}"
                                                    data-global-image="{{ asset($about->image_2) }}"
                                                    data-caption="{{ $about->image_2 }}" alt="About image 2"
                                                    title="Image 2">
                                                <span>02</span>
                                            </div>
                                        @else
                                            <div class="about-image-placeholder">
                                                <i class="fas fa-image"></i>
                                            </div>
                                        @endif
                                    </div>
                                </td>

                                <td class="text-center">
                                    @if ($about->status)
                                        <span class="about-status active">
                                            <span></span>
                                            Active
                                        </span>
                                    @else
                                        <span class="about-status inactive">
                                            <span></span>
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="about-action-group">
                                        <a href="{{ route('about_sections.show', $about->id) }}"
                                            class="about-action-btn view" title="View About Section">
                                            View
                                        </a>

                                        <a href="{{ route('about_sections.edit', $about->id) }}"
                                            class="about-action-btn edit" title="Edit About Section">
                                            Edit
                                        </a>

                                        <form action="{{ route('about_sections.destroy', $about->id) }}" method="POST"
                                            class="about-delete-form">

                                            @csrf
                                            @method('DELETE')

                                            <button type="button" class="about-action-btn delete delete-confirm"
                                                title="Delete About Section">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="about-empty-state">
                                        <div class="about-empty-icon">
                                            <i class="fas fa-address-card"></i>
                                        </div>

                                        <h4>No About Sections Found</h4>

                                        <p>
                                            You haven't added any about sections yet.
                                            Start by creating your first section.
                                        </p>

                                        <a href="{{ route('about_sections.create') }}" class="about-empty-btn">
                                            <i class="fas fa-plus"></i>
                                            Add First Section
                                        </a>
                                    </div>

                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="about-table-footer">
                <span>
                    Showing {{ $abouts->count() }} about sections
                </span>

                <span>
                    <i class="fas fa-shield-alt"></i>
                    About Content Management
                </span>
            </div>
        </div>
    </div>
@stop

@section('js')
    <script src="{{ asset('js/backend/about_page/index_page/delete_confirm.js') }}"></script>
@stop
