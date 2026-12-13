@extends('adminlte::page')

@section('title', 'View News')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/news_page/show_page/news_show_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/news_page/show_page/news_show_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/news_page/show_page/news_show_information.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/news_page/show_page/news_show_content.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/news_page/show_page/news_show_resp.css') }}">
@stop

@section('content_header')
    <div class="news-show-header">
        <div class="news-show-heading">
            <span class="news-show-eyebrow">CONTENT MANAGEMENT</span>
            <h3>News Details</h3>
            <p>View and manage the complete information of this news article.</p>
        </div>

        <div class="news-show-actions">
            <a href="{{ route('news.index') }}" class="news-btn news-btn-secondary">
                Back to News
            </a>

            <a href="{{ route('news.edit', $news->id) }}" class="news-btn news-btn-primary">
                Edit News
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="news-show-wrapper">

        {{-- News Overview --}}
        <div class="news-overview-card">
            <div class="news-overview-top">
                <div>
                    <span class="news-section-label">NEWS OVERVIEW</span>
                    <h4>{{ $news->title }}</h4>
                    <p>
                        Review the publication details, category, and current status.
                    </p>
                </div>

                <div class="news-overview-badges">
                    @if ($news->status)
                        <span class="news-status-badge news-status-active">Active</span>
                    @else
                        <span class="news-status-badge news-status-inactive">Inactive</span>
                    @endif

                    @if ($news->type === 'featured')
                        <span class="news-type-badge news-type-featured">Featured Video</span>
                    @else
                        <span class="news-type-badge news-type-list">List News</span>
                    @endif
                </div>
            </div>

            <div class="news-overview-footer">
                <span>News Reference</span>
                <strong>#{{ $news->id }}</strong>
            </div>
        </div>

        {{-- Information Section --}}
        <div class="news-content-card">
            <div class="news-card-heading">
                <div>
                    <span class="news-section-label">GENERAL INFORMATION</span>
                    <h5>Publication Details</h5>
                </div>
            </div>

            <div class="news-information-grid">

                <div class="news-information-item">
                    <span class="news-information-label">News Title</span>
                    <h6>{{ $news->title ?: 'N/A' }}</h6>
                </div>

                <div class="news-information-item">
                    <span class="news-information-label">Category</span>
                    <h6>{{ $news->category ?: 'N/A' }}</h6>
                </div>

                <div class="news-information-item">
                    <span class="news-information-label">Author</span>
                    <h6>{{ $news->author ?: 'N/A' }}</h6>
                </div>

                <div class="news-information-item">
                    <span class="news-information-label">Publication Date</span>
                    <h6>
                        {{ $news->news_date ? \Carbon\Carbon::parse($news->news_date)->format('d M Y') : 'N/A' }}
                    </h6>
                </div>

                <div class="news-information-item">
                    <span class="news-information-label">News Type</span>
                    <h6>
                        @if ($news->type === 'featured')
                            <span class="news-type-badge news-type-featured">Featured Video</span>
                        @else
                            <span class="news-type-badge news-type-list">List News</span>
                        @endif
                    </h6>
                </div>

                <div class="news-information-item">
                    <span class="news-information-label">Publication Status</span>
                    <h6>
                        @if ($news->status)
                            <span class="news-status-badge news-status-active">Active</span>
                        @else
                            <span class="news-status-badge news-status-inactive">Inactive</span>
                        @endif
                    </h6>
                </div>

            </div>
        </div>

        {{-- Video Section --}}
        @if ($news->video_url)
            <div class="news-content-card">
                <div class="news-card-heading">
                    <div>
                        <span class="news-section-label">MEDIA INFORMATION</span>
                        <h5>Featured Video</h5>
                    </div>
                </div>

                <div class="news-video-container">
                    <span class="news-information-label">Video URL</span>

                    <a href="{{ $news->video_url }}" class="news-video-link" target="_blank" rel="noopener noreferrer">
                        {{ $news->video_url }}
                    </a>
                </div>
            </div>
        @endif

        {{-- Description Section --}}
        <div class="news-content-card">
            <div class="news-card-heading">
                <div>
                    <span class="news-section-label">ARTICLE CONTENT</span>
                    <h5>News Description</h5>
                </div>
            </div>

            <div class="news-description">
                @if ($news->description)
                    {{ $news->description }}
                @else
                    <span class="news-empty-description">
                        No description available for this news article.
                    </span>
                @endif
            </div>
        </div>

    </div>
@stop
