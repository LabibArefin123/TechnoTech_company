
@extends('adminlte::page')

@section('title', 'News Sections')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/news_section_page/index_page/index_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/news_section_page/index_page/index_overview.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/news_section_page/index_page/index_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/news_section_page/index_page/index_actions.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/news_section_page/index_page/index_resp.css') }}">
@stop

@section('content_header')
    <div class="section-index-header">
        <div>
            <span class="section-index-eyebrow">CONTENT MANAGEMENT</span>
            <h3>News Sections</h3>
            <p>Manage the sections used to organize your website news articles.</p>
        </div>

        <a href="{{ route('news_sections.create') }}" class="section-index-add-btn">
            Add New Section
        </a>
    </div>
@stop

@section('content')
    <div class="section-index-wrapper">

        {{-- Overview --}}
        <div class="section-index-overview">
            <div class="section-overview-info">
                <span class="section-overview-label">TOTAL SECTIONS</span>
                <h3>{{ $sections->count() }}</h3>
                <p>News sections available in the system</p>
            </div>

            <div class="section-overview-side">
                <span class="section-overview-indicator">SECTION MANAGEMENT</span>
                <span class="section-overview-description">
                    Organize your news content
                </span>
            </div>
        </div>

        {{-- Section Table --}}
        <div class="section-index-card">

            <div class="section-index-card-header">
                <div>
                    <span class="section-index-card-label">CONTENT DIRECTORY</span>
                    <h5>All News Sections</h5>
                    <p>View, update, and manage your existing sections.</p>
                </div>

                <span class="section-index-count">
                    {{ $sections->count() }} {{ $sections->count() === 1 ? 'Section' : 'Sections' }}
                </span>
            </div>

            <div class="section-table-responsive">
                <table class="table section-index-table">
                    <thead>
                        <tr>
                            <th width="7%">#</th>
                            <th width="30%">Section Title</th>
                            <th>Subtitle</th>
                            <th width="22%" class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($sections as $key => $section)
                            <tr>
                                <td>
                                    <span class="section-row-number">{{ $key + 1 }}</span>
                                </td>

                                <td>
                                    <div class="section-title-cell">
                                        <span class="section-title-text">
                                            {{ $section->title }}
                                        </span>
                                        <small>Section #{{ $section->id }}</small>
                                    </div>
                                </td>

                                <td>
                                    <span class="section-subtitle-text">
                                        {{ $section->subtitle ?: 'No subtitle provided' }}
                                    </span>
                                </td>

                                <td>
                                    <div class="section-table-actions">
                                        <a href="{{ route('news_sections.show', $section->id) }}"
                                            class="section-action-btn section-action-view">
                                            View
                                        </a>

                                        <a href="{{ route('news_sections.edit', $section->id) }}"
                                            class="section-action-btn section-action-edit">
                                            Edit
                                        </a>

                                        <form action="{{ route('news_sections.destroy', $section->id) }}"
                                            method="POST"
                                            class="section-delete-form"
                                            onsubmit="return confirm('Are you sure you want to delete this news section?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="section-action-btn section-action-delete">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    <div class="section-empty-state">
                                        <h5>No News Sections Found</h5>
                                        <p>There are currently no news sections available.</p>
                                        <a href="{{ route('news_sections.create') }}"
                                            class="section-empty-add-btn">
                                            Create Your First Section
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (method_exists($sections, 'links'))
                <div class="section-index-pagination">
                    {{ $sections->links() }}
                </div>
            @endif

        </div>
    </div>
@stop
