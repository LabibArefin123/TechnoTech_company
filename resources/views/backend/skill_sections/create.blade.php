@extends('adminlte::page')

@section('title', 'Create Skill')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/skill_page/form_part/form_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/skill_page/form_part/form_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/skill_page/form_part/form_fields.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/skill_page/form_part/form_upload.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/skill_page/form_part/form_resp.css') }}">
@stop

@section('content')
    <div class="skill-form-header create-header">
        <div class="skill-form-header-content">
            <div class="skill-form-header-icon">
                <i class="fas fa-plus-circle"></i>
            </div>
            <div>
                <h3>Create New Skill</h3>
                <p>Add a new skill to your portfolio.</p>
            </div>
        </div>

        <a href="{{ route('skill_sections.index') }}" class="skill-form-back-btn">
            <i class="fas fa-arrow-left"></i>
            Back to Skills
        </a>
    </div>
    <div class="skill-form-page">

        <form action="{{ route('skill_sections.store') }}" method="POST" enctype="multipart/form-data"
            id="skillCreateForm">
            @csrf

            <div class="skill-form-card">

                <div class="skill-form-section-heading">
                    <div class="skill-section-icon">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <div>
                        <h5>Skill Information</h5>
                        <p>Enter the main heading and description for your skill section.</p>
                    </div>
                </div>

                <div class="skill-form-grid">

                    <div class="skill-form-group">
                        <label for="title">Title <span class="required">*</span></label>
                        <input type="text" id="title" name="title" value="{{ old('title') }}"
                            class="form-control @error('title') is-invalid @enderror" placeholder="Enter section title"
                            required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="skill-form-group">
                        <label for="subtitle">Subtitle</label>
                        <input type="text" id="subtitle" name="subtitle" value="{{ old('subtitle') }}"
                            class="form-control @error('subtitle') is-invalid @enderror"
                            placeholder="Enter section subtitle">
                        @error('subtitle')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="skill-form-group full-width">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="4"
                            class="form-control @error('description') is-invalid @enderror" placeholder="Write a short description...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="skill-form-divider"></div>

                <div class="skill-form-section-heading">
                    <div class="skill-section-icon proficiency-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div>
                        <h5>Skill Details</h5>
                        <p>Configure the skill name, proficiency and display order.</p>
                    </div>
                </div>

                <div class="skill-form-grid">

                    <div class="skill-form-group">
                        <label for="name">Skill Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                            class="form-control @error('name') is-invalid @enderror" placeholder="e.g. Laravel">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="skill-form-group">
                        <label for="percent">Proficiency Percentage (%)</label>
                        <div class="skill-input-suffix">
                            <input type="number" id="percent" name="percent" value="{{ old('percent', 0) }}"
                                min="0" max="100" class="form-control @error('percent') is-invalid @enderror"
                                placeholder="0 - 100">
                            <span>%</span>
                        </div>
                        @error('percent')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror

                        <div class="skill-live-preview">
                            <div class="skill-live-preview-heading">
                                <span>Proficiency Preview</span>
                                <strong id="skillPercentValue">{{ old('percent', 0) }}%</strong>
                            </div>
                            <div class="skill-live-track">
                                <div class="skill-live-fill" id="skillPercentBar"
                                    style="width: {{ max(0, min(100, (int) old('percent', 0))) }}%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="skill-form-group">
                        <label for="serial">Display Serial</label>
                        <input type="number" id="serial" name="serial" value="{{ old('serial', 1) }}" min="0"
                            class="form-control @error('serial') is-invalid @enderror" placeholder="Enter display order">
                        @error('serial')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="skill-form-group">
                        <label for="status">Status</label>
                        <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                            <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="skill-form-divider"></div>

                <div class="skill-form-section-heading">
                    <div class="skill-section-icon image-icon">
                        <i class="fas fa-image"></i>
                    </div>
                    <div>
                        <h5>Skill Image</h5>
                        <p>Upload an optional image for this skill.</p>
                    </div>
                </div>

                <div class="skill-image-upload">
                    <label for="image" class="skill-upload-area">
                        <div class="skill-upload-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <strong>Choose an image</strong>
                        <span>JPG, JPEG, PNG or WEBP</span>
                        <input type="file" name="image" id="image" accept=".jpg,.jpeg,.png,.webp"
                            class="@error('image') is-invalid @enderror">
                    </label>

                    <div class="skill-image-preview" id="skillImagePreview">
                        <img src="" id="skillPreviewImage" alt="Skill preview">
                    </div>

                    @error('image')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <div class="skill-form-footer">
                    <a href="{{ route('skill_sections.index') }}" class="skill-cancel-btn">
                        Cancel
                    </a>

                    <button type="submit" class="skill-submit-btn">
                        <i class="fas fa-save"></i>
                        Save Skill
                    </button>
                </div>

            </div>
        </form>
    </div>
@stop


@section('js')
    <script src="{{ asset('js/backend/skill_page/form_part/form.js') }}"></script>
@stop
