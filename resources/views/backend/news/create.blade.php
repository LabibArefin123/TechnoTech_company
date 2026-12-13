
@extends('adminlte::page')

@section('title', 'Add News')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/news_page/form_part/news_form_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/news_page/form_part/news_form_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/news_page/form_part/news_form_fields.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/news_page/form_part/news_form_sections.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/news_page/form_part/news_form_resp.css') }}">
@stop

@section('content_header')
    <div class="news-form-header">
        <div>
            <div class="news-form-breadcrumb">
                <span>Content Management</span>
                <span>/</span>
                <span>News Management</span>
                <span>/</span>
                <strong>Add News</strong>
            </div>

            <h1>Add New News</h1>
            <p>Create and publish news articles, announcements and featured videos.</p>
        </div>

        <a href="{{ route('news.index') }}" class="news-form-back-btn">
            Back to News
        </a>
    </div>
@stop

@section('content')

    <div class="news-form-wrapper">

        {{-- Form Introduction --}}
        <div class="news-form-intro">
            <div class="news-form-intro-icon">N</div>

            <div>
                <h5>News Information</h5>
                <p>Complete the information below to create a new news article.</p>
            </div>
        </div>

        {{-- Main Form --}}
        <div class="news-form-card">

            <div class="news-form-card-header">
                <div>
                    <h5>News Details</h5>
                    <p>Provide the basic information and publication settings.</p>
                </div>

                <span class="news-required-label">Required fields *</span>
            </div>

            <form action="{{ route('news.store') }}" method="POST">

                @csrf

                <div class="news-form-body">

                    {{-- Basic Information --}}
                    <div class="news-form-section">

                        <div class="news-section-heading">
                            <h6>Basic Information</h6>
                            <p>Enter the news category, title, author and publication date.</p>
                        </div>

                        <div class="row g-4">

                            {{-- Category --}}
                            <div class="col-md-6">
                                <label for="category" class="news-form-label">
                                    Category <span>*</span>
                                </label>

                                <input type="text"
                                    name="category"
                                    id="category"
                                    value="{{ old('category') }}"
                                    class="form-control news-form-control @error('category') is-invalid @enderror"
                                    placeholder="e.g. Engineering"
                                    required>

                                @error('category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Title --}}
                            <div class="col-md-6">
                                <label for="title" class="news-form-label">
                                    News Title <span>*</span>
                                </label>

                                <input type="text"
                                    name="title"
                                    id="title"
                                    value="{{ old('title') }}"
                                    class="form-control news-form-control @error('title') is-invalid @enderror"
                                    placeholder="Enter news title"
                                    required>

                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Author --}}
                            <div class="col-md-6">
                                <label for="author" class="news-form-label">
                                    Author
                                </label>

                                <input type="text"
                                    name="author"
                                    id="author"
                                    value="{{ old('author') }}"
                                    class="form-control news-form-control @error('author') is-invalid @enderror"
                                    placeholder="e.g. TechnoTech Engineering Ltd">

                                @error('author')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Date --}}
                            <div class="col-md-6">
                                <label for="news_date" class="news-form-label">
                                    News Date
                                </label>

                                <input type="date"
                                    name="news_date"
                                    id="news_date"
                                    value="{{ old('news_date') }}"
                                    class="form-control news-form-control @error('news_date') is-invalid @enderror">

                                @error('news_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                    </div>

                    <div class="news-form-divider"></div>

                    {{-- Publication Settings --}}
                    <div class="news-form-section">

                        <div class="news-section-heading">
                            <h6>Publication Settings</h6>
                            <p>Choose the news format and control its publication status.</p>
                        </div>

                        <div class="row g-4">

                            {{-- Type --}}
                            <div class="col-md-6">
                                <label for="type" class="news-form-label">
                                    News Type <span>*</span>
                                </label>

                                <select name="type"
                                    id="type"
                                    class="form-control news-form-control @error('type') is-invalid @enderror"
                                    required>

                                    <option value="list" {{ old('type', 'list') == 'list' ? 'selected' : '' }}>
                                        List News
                                    </option>

                                    <option value="featured" {{ old('type') == 'featured' ? 'selected' : '' }}>
                                        Featured Video
                                    </option>

                                </select>

                                <small class="news-field-help">
                                    Choose whether this news appears as a regular list item or featured video.
                                </small>

                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Status --}}
                            <div class="col-md-6">
                                <label for="status" class="news-form-label">
                                    Publication Status <span>*</span>
                                </label>

                                <select name="status"
                                    id="status"
                                    class="form-control news-form-control @error('status') is-invalid @enderror"
                                    required>

                                    <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>
                                        Active
                                    </option>

                                    <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>
                                        Inactive
                                    </option>

                                </select>

                                <small class="news-field-help">
                                    Active news can be displayed on your website.
                                </small>

                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                    </div>

                    <div class="news-form-divider"></div>

                    {{-- Video Information --}}
                    <div class="news-form-section">

                        <div class="news-section-heading">
                            <h6>Featured Video Information</h6>
                            <p>Add a Facebook or YouTube embed URL if this news contains a featured video.</p>
                        </div>

                        <div class="row">

                            <div class="col-12">

                                <label for="video_url" class="news-form-label">
                                    Video Embed URL
                                </label>

                                <input type="text"
                                    name="video_url"
                                    id="video_url"
                                    value="{{ old('video_url') }}"
                                    class="form-control news-form-control @error('video_url') is-invalid @enderror"
                                    placeholder="Enter Facebook or YouTube embed URL">

                                <small class="news-field-help">
                                    Optional. Required only if your application needs a video for featured news.
                                </small>

                                @error('video_url')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                        </div>

                    </div>

                    <div class="news-form-divider"></div>

                    {{-- Description --}}
                    <div class="news-form-section">

                        <div class="news-section-heading">
                            <h6>News Description</h6>
                            <p>Write the main content or summary of your news article.</p>
                        </div>

                        <label for="description" class="news-form-label">
                            Description
                        </label>

                        <textarea name="description"
                            id="description"
                            rows="6"
                            class="form-control news-form-control news-description-control @error('description') is-invalid @enderror"
                            placeholder="Write your news description here...">{{ old('description') }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                </div>

                {{-- Form Footer --}}
                <div class="news-form-footer">

                    <a href="{{ route('news.index') }}" class="news-form-cancel-btn">
                        Cancel
                    </a>

                    <button type="submit" class="news-form-submit-btn">
                        Save News
                    </button>

                </div>

            </form>

        </div>

    </div>

@stop
