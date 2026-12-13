
@extends('adminlte::page')

@section('title', 'Edit News')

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
                <strong>Edit News</strong>
            </div>

            <h1>Edit News</h1>
            <p>Update your news article, video information and publication settings.</p>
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
                <h5>Update News Information</h5>
                <p>Review and modify the details of your existing news article.</p>
            </div>
        </div>

        {{-- Main Form --}}
        <div class="news-form-card">

            <div class="news-form-card-header">
                <div>
                    <h5>Edit News Details</h5>
                    <p>Make the necessary changes to your news article.</p>
                </div>

                <span class="news-edit-reference">
                    News #{{ $news->id }}
                </span>
            </div>

            <form action="{{ route('news.update', $news->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="news-form-body">

                    {{-- Basic Information --}}
                    <div class="news-form-section">

                        <div class="news-section-heading">
                            <h6>Basic Information</h6>
                            <p>Update the category, title, author and publication date.</p>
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
                                    value="{{ old('category', $news->category) }}"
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
                                    value="{{ old('title', $news->title) }}"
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
                                    value="{{ old('author', $news->author) }}"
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
                                    value="{{ old('news_date', $news->news_date ? \Carbon\Carbon::parse($news->news_date)->format('Y-m-d') : '') }}"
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
                            <p>Manage the news format and publication status.</p>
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

                                    <option value="list"
                                        {{ old('type', $news->type) == 'list' ? 'selected' : '' }}>
                                        List News
                                    </option>

                                    <option value="featured"
                                        {{ old('type', $news->type) == 'featured' ? 'selected' : '' }}>
                                        Featured Video
                                    </option>

                                </select>

                                <small class="news-field-help">
                                    Select the display format for this news article.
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

                                    <option value="1"
                                        {{ old('status', $news->status) == '1' ? 'selected' : '' }}>
                                        Active
                                    </option>

                                    <option value="0"
                                        {{ old('status', $news->status) == '0' ? 'selected' : '' }}>
                                        Inactive
                                    </option>

                                </select>

                                <small class="news-field-help">
                                    Choose whether this news should be published.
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
                            <p>Update the Facebook or YouTube embed URL associated with this news.</p>
                        </div>

                        <label for="video_url" class="news-form-label">
                            Video Embed URL
                        </label>

                        <input type="text"
                            name="video_url"
                            id="video_url"
                            value="{{ old('video_url', $news->video_url) }}"
                            class="form-control news-form-control @error('video_url') is-invalid @enderror"
                            placeholder="Enter Facebook or YouTube embed URL">

                        <small class="news-field-help">
                            Optional. Keep the existing URL or enter a new video embed URL.
                        </small>

                        @error('video_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="news-form-divider"></div>

                    {{-- Description --}}
                    <div class="news-form-section">

                        <div class="news-section-heading">
                            <h6>News Description</h6>
                            <p>Update the main content or summary of your news article.</p>
                        </div>

                        <label for="description" class="news-form-label">
                            Description
                        </label>

                        <textarea name="description"
                            id="description"
                            rows="6"
                            class="form-control news-form-control news-description-control @error('description') is-invalid @enderror"
                            placeholder="Write your news description here...">{{ old('description', $news->description) }}</textarea>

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
                        Update News
                    </button>

                </div>

            </form>

        </div>

    </div>

@stop

