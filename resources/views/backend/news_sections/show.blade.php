
@extends('adminlte::page')

@section('title', 'View News Section')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/news_section_page/show_page/show_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/news_section_page/show_page/show_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/news_section_page/show_page/show_information.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/news_section_page/show_page/show_content.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/news_section_page/show_page/show_responsive.css') }}">
@stop

@section('content_header')
    <div class="section-show-header">
        <div>
            <span class="section-show-eyebrow">CONTENT MANAGEMENT</span>
            <h3>News Section Details</h3>
            <p>View the information and configuration of this news section.</p>
        </div>

        <div class="section-show-actions">
            <a href="{{ route('news_sections.index') }}" class="section-show-btn section-show-btn-secondary">
                Back to Sections
            </a>

            <a href="{{ route('news_sections.edit', $section->id) }}" class="section-show-btn section-show-btn-primary">
                Edit Section
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="section-show-wrapper">

        {{-- Overview --}}
        <div class="section-show-overview">
            <div class="section-show-overview-main">
                <span class="section-show-label">SECTION OVERVIEW</span>
                <h4>{{ $section->title }}</h4>

                <p>
                    {{ $section->subtitle ?: 'No subtitle has been added to this section.' }}
                </p>
            </div>

            <div class="section-show-reference">
                <span>SECTION REFERENCE</span>
                <strong>#{{ $section->id }}</strong>
            </div>
        </div>

        {{-- Section Information --}}
        <div class="section-show-card">
            <div class="section-show-card-header">
                <div>
                    <span class="section-show-label">GENERAL INFORMATION</span>
                    <h5>Section Information</h5>
                    <p>Details configured for this news section.</p>
                </div>
            </div>

            <div class="section-show-information-grid">

                <div class="section-show-information-item">
                    <span class="section-show-information-label">Section Title</span>
                    <h6>{{ $section->title ?: 'N/A' }}</h6>
                </div>

                <div class="section-show-information-item">
                    <span class="section-show-information-label">Subtitle</span>
                    <h6>{{ $section->subtitle ?: 'N/A' }}</h6>
                </div>

                <div class="section-show-information-item">
                    <span class="section-show-information-label">Section ID</span>
                    <h6>#{{ $section->id }}</h6>
                </div>

            </div>
        </div>

        {{-- Display Preview --}}
        <div class="section-show-card">
            <div class="section-show-card-header">
                <div>
                    <span class="section-show-label">FRONTEND PREVIEW</span>
                    <h5>Section Appearance</h5>
                    <p>A simple preview of how the section heading may appear.</p>
                </div>
            </div>

            <div class="section-show-preview">
                <span class="section-show-preview-caption">NEWS SECTION</span>

                <h3>{{ $section->title ?: 'Section Title' }}</h3>

                <p>
                    {{ $section->subtitle ?: 'Your section subtitle will appear here.' }}
                </p>

                <div class="section-show-preview-line"></div>
            </div>
        </div>

    </div>
@stop
