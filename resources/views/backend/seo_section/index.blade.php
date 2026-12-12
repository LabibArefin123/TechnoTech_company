@extends('adminlte::page')

@section('title', 'SEO Settings')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/seo_page/index_page/index_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/seo_page/index_page/index_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/seo_page/index_page/index_cards.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/seo_page/index_page/index_preview.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/seo_page/index_page/index_resp.css') }}">
  
@stop

@section('content')

<div class="container-fluid seo-page">

    {{-- CONTENT HEADER --}}
    <div class="seo-content-header">

        <div class="seo-header-left">

            <div class="seo-header-icon">
                <i class="fas fa-search"></i>
            </div>

            <div>
                <h3 class="seo-header-title">SEO Settings</h3>

                <p class="seo-header-description">
                    Manage your website's search engine optimization information.
                </p>

                <div class="seo-breadcrumb">
                    <a href="{{ url('/admin') }}">Dashboard</a>
                    <i class="fas fa-chevron-right"></i>
                    <span>SEO Settings</span>
                </div>
            </div>

        </div>

        <div class="seo-header-status">
            <i class="fas fa-circle"></i>
            SEO Management
        </div>

    </div>


    {{-- SEO INFORMATION --}}
    <div class="card seo-card">

        <div class="card-header">

            <div class="d-flex align-items-center">

                <span class="seo-icon-box mr-3">
                    <i class="fas fa-file-alt"></i>
                </span>

                <div>
                    <h5 class="mb-1 font-weight-bold">
                        Current SEO Information
                    </h5>

                    <small class="seo-muted">
                        Overview of your saved website metadata.
                    </small>
                </div>

            </div>

        </div>


        <div class="card-body">

            <div class="seo-information-grid">

                {{-- META TITLE --}}
                <div class="seo-info-item">

                    <div class="seo-info-label">
                        <i class="fas fa-heading"></i>
                        Meta Title
                    </div>

                    <p class="seo-info-value {{ empty($seo?->meta_title) ? 'seo-empty-value' : '' }}">
                        {{ $seo?->meta_title ?: 'Not Set' }}
                    </p>

                    @if($seo?->meta_title)
                        <button type="button"
                            class="seo-copy-btn"
                            data-copy="{{ $seo->meta_title }}">
                            <i class="far fa-copy"></i> Copy
                        </button>
                    @endif

                </div>


                {{-- META KEYWORDS --}}
                <div class="seo-info-item">

                    <div class="seo-info-label">
                        <i class="fas fa-tags"></i>
                        Meta Keywords
                    </div>

                    <p class="seo-info-value {{ empty($seo?->meta_keywords) ? 'seo-empty-value' : '' }}">
                        {{ $seo?->meta_keywords ?: 'Not Set' }}
                    </p>

                    @if($seo?->meta_keywords)
                        <button type="button"
                            class="seo-copy-btn"
                            data-copy="{{ $seo->meta_keywords }}">
                            <i class="far fa-copy"></i> Copy
                        </button>
                    @endif

                </div>


                {{-- META DESCRIPTION --}}
                <div class="seo-info-item seo-info-full">

                    <div class="seo-info-label">
                        <i class="fas fa-align-left"></i>
                        Meta Description
                    </div>

                    <p class="seo-info-value {{ empty($seo?->meta_description) ? 'seo-empty-value' : '' }}">
                        {{ $seo?->meta_description ?: 'Not Set' }}
                    </p>

                    @if($seo?->meta_description)
                        <button type="button"
                            class="seo-copy-btn"
                            data-copy="{{ $seo->meta_description }}">
                            <i class="far fa-copy"></i> Copy
                        </button>
                    @endif

                </div>


                {{-- OG TITLE --}}
                <div class="seo-info-item">

                    <div class="seo-info-label">
                        <i class="fas fa-share-alt"></i>
                        Open Graph Title
                    </div>

                    <p class="seo-info-value {{ empty($seo?->og_title) ? 'seo-empty-value' : '' }}">
                        {{ $seo?->og_title ?: 'Not Set' }}
                    </p>

                </div>


                {{-- OG DESCRIPTION --}}
                <div class="seo-info-item">

                    <div class="seo-info-label">
                        <i class="fas fa-share-square"></i>
                        Open Graph Description
                    </div>

                    <p class="seo-info-value {{ empty($seo?->og_description) ? 'seo-empty-value' : '' }}">
                        {{ $seo?->og_description ?: 'Not Set' }}
                    </p>

                </div>

            </div>


            {{-- GOOGLE PREVIEW --}}
            <div class="seo-preview-section">

                <div class="seo-preview-heading">
                    <i class="fab fa-google"></i>
                    Search Engine Preview
                </div>

                <div class="seo-google-preview">

                    <div class="seo-google-url">
                        {{ config('app.url') }}
                    </div>

                    <div class="seo-google-title">
                        {{ $seo?->meta_title ?: 'Your Website Title' }}
                    </div>

                    <p class="seo-google-description">
                        {{ $seo?->meta_description ?: 'Your website description will appear here.' }}
                    </p>

                </div>

                <p class="seo-preview-note">
                    <i class="fas fa-info-circle mr-1"></i>
                    Illustrative preview. Actual search results may vary.
                </p>

            </div>


            {{-- ACTION --}}
            <div class="seo-card-actions">

                <a href="{{ route('seo.edit') }}" class="btn seo-btn-primary">
                    <i class="fas fa-edit"></i>
                    Edit SEO Settings
                </a>

            </div>

        </div>

    </div>

</div>

@endsection

@section('js')
    <script src="{{ asset('js/backend/seo_page/index_page/index.js') }}"></script>
@endsection