@extends('adminlte::page')

@section('title', 'Edit SEO Settings')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/seo_page/edit_page/edit_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/seo_page/edit_page/edit_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/seo_page/edit_page/edit_form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/seo_page/edit_page/edit_resp.css') }}">
@endsection

@section('content')
    <div class="edit-container-fluid seo-page">
        {{-- SEO PAGE HEADER --}}
        <div class="seo-content-header seo-edit-header">

            <div class="seo-header-left">

                <div class="seo-header-icon">
                    <i class="fas fa-sliders-h"></i>
                </div>

                <div class="seo-header-content">

                    <h3 class="seo-header-title">
                        Edit SEO Settings
                    </h3>

                    <p class="seo-header-description">
                        Configure your website's metadata and social sharing information.
                    </p>

                    <div class="seo-breadcrumb">
                        <a href="{{ url('/admin') }}">Dashboard</a>
                        <i class="fas fa-chevron-right"></i>

                        <a href="{{ route('seo.index') }}">SEO Settings</a>
                        <i class="fas fa-chevron-right"></i>

                        <span>Edit Settings</span>
                    </div>

                </div>

            </div>

            <div class="seo-header-actions">

                <span class="seo-header-status">
                    <i class="fas fa-circle"></i>
                    Editing Mode
                </span>

                <a href="{{ route('seo.index') }}" class="seo-edit-back">
                    <i class="fas fa-arrow-left"></i>
                    Back to SEO
                </a>

            </div>

        </div>

        {{-- EDIT CARD --}}
        <div class="card seo-card seo-edit-card">

            <div class="card-header">

                <div class="d-flex align-items-center">

                    <span class="seo-icon-box mr-3">
                        <i class="fas fa-pen-nib"></i>
                    </span>

                    <div>
                        <h5 class="mb-1 font-weight-bold">
                            SEO Configuration
                        </h5>

                        <small class="seo-muted">
                            Update your website metadata below.
                        </small>
                    </div>

                </div>

            </div>


            <div class="card-body">

                {{-- INFORMATION --}}
                <div class="seo-edit-intro">

                    <i class="fas fa-lightbulb"></i>

                    <div>
                        <h6>SEO Optimization Tips</h6>

                        <p>
                            Use a meaningful title, descriptive summary,
                            relevant keywords, and appropriate Open Graph
                            information for social media sharing.
                        </p>
                    </div>

                </div>


                <form action="{{ route('seo.update') }}" method="POST">

                    @csrf

                    {{-- META INFORMATION --}}
                    <div class="seo-form-section">

                        <div class="seo-form-section-heading">
                            <i class="fas fa-globe"></i>
                            Search Engine Metadata
                        </div>


                        {{-- META TITLE --}}
                        <div class="seo-form-group">

                            <label class="seo-form-label">
                                <i class="fas fa-heading"></i>
                                Meta Title
                            </label>

                            <input type="text" name="meta_title" id="meta_title"
                                class="seo-form-control @error('meta_title') is-invalid @enderror"
                                placeholder="Enter website meta title" value="{{ old('meta_title', $seo?->meta_title) }}">

                            @error('meta_title')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror

                            <small class="seo-form-help">
                                Recommended: 50–60 characters.
                            </small>

                            <div class="seo-character-count">
                                <span id="titleCount">0</span>/60 characters
                            </div>

                        </div>


                        {{-- META DESCRIPTION --}}
                        <div class="seo-form-group">

                            <label class="seo-form-label">
                                <i class="fas fa-align-left"></i>
                                Meta Description
                            </label>

                            <textarea name="meta_description" id="meta_description"
                                class="seo-form-control @error('meta_description') is-invalid @enderror" rows="5"
                                placeholder="Write your website meta description...">{{ old('meta_description', $seo?->meta_description) }}</textarea>

                            @error('meta_description')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror

                            <small class="seo-form-help">
                                Recommended: approximately 150–160 characters.
                            </small>

                            <div class="seo-character-count">
                                <span id="descriptionCount">0</span>/160 characters
                            </div>

                        </div>


                        {{-- META KEYWORDS --}}
                        <div class="seo-form-group">

                            <label class="seo-form-label">
                                <i class="fas fa-tags"></i>
                                Meta Keywords
                            </label>

                            <input type="text" name="meta_keywords" id="meta_keywords"
                                class="seo-form-control @error('meta_keywords') is-invalid @enderror"
                                placeholder="Laravel, PHP, Web Development..."
                                value="{{ old('meta_keywords', $seo?->meta_keywords) }}">

                            @error('meta_keywords')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror

                            <small class="seo-form-help">
                                Separate keywords using commas.
                            </small>

                        </div>

                    </div>


                    <div class="seo-edit-divider"></div>


                    {{-- OPEN GRAPH INFORMATION --}}
                    <div class="seo-form-section">

                        <div class="seo-form-section-heading">
                            <i class="fas fa-share-alt"></i>
                            Social Media Metadata
                        </div>


                        {{-- OG TITLE --}}
                        <div class="seo-form-group">

                            <label class="seo-form-label">
                                <i class="fas fa-share-square"></i>
                                Open Graph Title
                            </label>

                            <input type="text" name="og_title" id="og_title"
                                class="seo-form-control @error('og_title') is-invalid @enderror"
                                placeholder="Enter social sharing title" value="{{ old('og_title', $seo?->og_title) }}">

                            @error('og_title')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror

                            <small class="seo-form-help">
                                Title displayed when your website is shared on social media.
                            </small>

                        </div>


                        {{-- OG DESCRIPTION --}}
                        <div class="seo-form-group">

                            <label class="seo-form-label">
                                <i class="fas fa-align-left"></i>
                                Open Graph Description
                            </label>

                            <textarea name="og_description" id="og_description"
                                class="seo-form-control @error('og_description') is-invalid @enderror" rows="4"
                                placeholder="Enter social sharing description...">{{ old('og_description', $seo?->og_description) }}</textarea>

                            @error('og_description')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror

                        </div>

                    </div>


                    {{-- ACTIONS --}}
                    <div class="seo-edit-actions">

                        <a href="{{ route('seo.index') }}" class="btn seo-btn-cancel">
                            <i class="fas fa-times"></i>
                            Cancel
                        </a>

                        <button type="submit" class="btn seo-btn-save">
                            <i class="fas fa-save"></i>
                            Save SEO Settings
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection

@section('js')
    <script src="{{ asset('js/backend/seo_page/edit_page/edit.js') }}"></script>
@endsection
