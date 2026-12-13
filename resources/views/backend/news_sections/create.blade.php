@extends('adminlte::page')

@section('title', 'Add News Section')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/news_section_page/form_part/form_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/news_section_page/form_part/form_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/news_section_page/form_part/form_fields.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/news_section_page/form_part/form_actions.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/news_section_page/form_part/form_responsive.css') }}">
@stop

@section('content_header')
    <div class="section-form-header">
        <div>
            <span class="section-form-eyebrow">CONTENT MANAGEMENT</span>
            <h3>Add News Section</h3>
            <p>Create a section to organize and display news articles on your website.</p>
        </div>

        <a href="{{ route('news_sections.index') }}" class="section-btn section-btn-secondary">
            Back to Sections
        </a>
    </div>
@stop

@section('content')
    <div class="section-form-wrapper">
        <div class="section-form-card">

            <div class="section-form-card-header">
                <div>
                    <span class="section-form-label">SECTION CONFIGURATION</span>
                    <h5>Section Information</h5>
                    <p>Provide a title and subtitle for your news section.</p>
                </div>

                <span class="section-form-step">NEW SECTION</span>
            </div>

            <form action="{{ route('news_sections.store') }}" method="POST">
                @csrf

                <div class="section-form-body">
                    <div class="row g-4">

                        <div class="col-md-6">
                            <label for="title" class="section-input-label">
                                Section Title <span>*</span>
                            </label>

                            <input type="text" name="title" id="title"
                                class="form-control section-form-control @error('title') is-invalid @enderror"
                                value="{{ old('title') }}" placeholder="Example: Latest Updates" required>

                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <small class="section-input-hint">
                                Enter the main heading displayed above your news articles.
                            </small>
                        </div>

                        <div class="col-md-6">
                            <label for="subtitle" class="section-input-label">
                                Subtitle
                            </label>

                            <input type="text" name="subtitle" id="subtitle"
                                class="form-control section-form-control @error('subtitle') is-invalid @enderror"
                                value="{{ old('subtitle') }}" placeholder="Example: Articles & project updates">

                            @error('subtitle')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <small class="section-input-hint">
                                Add a short supporting description for this section.
                            </small>
                        </div>

                    </div>
                </div>

                <div class="section-form-footer">
                    <a href="{{ route('news_sections.index') }}" class="section-btn section-btn-cancel">
                        Cancel
                    </a>

                    <button type="submit" class="section-btn section-btn-primary">
                        Save Section
                    </button>
                </div>
            </form>

        </div>
    </div>
@stop
