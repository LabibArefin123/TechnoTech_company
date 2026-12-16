@extends('adminlte::page')

@section('title', 'Edit Skill')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/skill_page/form_part/form_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/skill_page/form_part/form_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/skill_page/form_part/form_fields.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/skill_page/form_part/form_upload.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/skill_page/form_part/form_resp.css') }}">
@stop

@section('content')
    <div class="skill-form-header edit-header">
        <div class="skill-form-header-content">
            <div class="skill-form-header-icon">
                <i class="fas fa-edit"></i>
            </div>
            <div>
                <h3>Edit Skill</h3>
                <p>Update skill information and proficiency details.</p>
            </div>
        </div>

        <a href="{{ route('skill_sections.index') }}" class="skill-form-back-btn">
            <i class="fas fa-arrow-left"></i>
            Back to Skills
        </a>
    </div>
    <div class="skill-form-page">

        <form action="{{ route('skill_sections.update', $skill->id) }}" method="POST" enctype="multipart/form-data"
            id="skillEditForm">
            @csrf
            @method('PUT')

            <div class="skill-form-card">

                <div class="skill-form-section-heading">
                    <div class="skill-section-icon">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <div>
                        <h5>Skill Information</h5>
                        <p>Update the main heading and description.</p>
                    </div>
                </div>

                <div class="skill-form-grid">

                    <div class="skill-form-group">
                        <label for="title">Title <span class="required">*</span></label>
                        <input type="text" id="title" name="title" value="{{ old('title', $skill->title) }}"
                            class="form-control @error('title') is-invalid @enderror" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="skill-form-group">
                        <label for="subtitle">Subtitle</label>
                        <input type="text" id="subtitle" name="subtitle" value="{{ old('subtitle', $skill->subtitle) }}"
                            class="form-control @error('subtitle') is-invalid @enderror">
                        @error('subtitle')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="skill-form-group full-width">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="4"
                            class="form-control @error('description') is-invalid @enderror">{{ old('description', $skill->description) }}</textarea>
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
                        <p>Manage the skill name, proficiency and display order.</p>
                    </div>
                </div>

                <div class="skill-form-grid">

                    <div class="skill-form-group">
                        <label for="name">Skill Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $skill->name) }}"
                            class="form-control @error('name') is-invalid @enderror">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="skill-form-group">
                        <label for="percent">Proficiency Percentage (%)</label>
                        <div class="skill-input-suffix">
                            <input type="number" id="percent" name="percent"
                                value="{{ old('percent', $skill->percent) }}" min="0" max="100"
                                class="form-control @error('percent') is-invalid @enderror">
                            <span>%</span>
                        </div>
                        @error('percent')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror

                        <div class="skill-live-preview">
                            <div class="skill-live-preview-heading">
                                <span>Proficiency Preview</span>
                                <strong id="skillPercentValue">{{ old('percent', $skill->percent) }}%</strong>
                            </div>
                            <div class="skill-live-track">
                                <div class="skill-live-fill" id="skillPercentBar"
                                    style="width: {{ max(0, min(100, (int) old('percent', $skill->percent))) }}%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="skill-form-group">
                        <label for="serial">Display Serial</label>
                        <input type="number" id="serial" name="serial" value="{{ old('serial', $skill->serial) }}"
                            min="0" class="form-control @error('serial') is-invalid @enderror">
                        @error('serial')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="skill-form-group">
                        <label for="status">Status</label>
                        <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                            <option value="1" {{ old('status', $skill->status) == '1' ? 'selected' : '' }}>Active
                            </option>
                            <option value="0" {{ old('status', $skill->status) == '0' ? 'selected' : '' }}>Inactive
                            </option>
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
                        <p>Replace the current image or keep the existing one.</p>
                    </div>
                </div>

                <div class="skill-image-upload">

                    @if ($skill->image)
                        <div class="skill-current-image">
                            <span>Current Image</span>
                            <img src="{{ asset($skill->image) }}" alt="{{ $skill->name ?: 'Current skill image' }}"
                                data-global-image="{{ asset($skill->image) }}"
                                data-caption="{{ $skill->name ?: 'Current Skill Image' }}">
                        </div>
                    @endif

                    <label for="image" class="skill-upload-area">
                        <div class="skill-upload-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <strong>Choose a replacement image</strong>
                        <span>JPG, JPEG, PNG or WEBP</span>
                        <input type="file" name="image" id="image" accept=".jpg,.jpeg,.png,.webp"
                            class="@error('image') is-invalid @enderror">
                    </label>

                    <div class="skill-image-preview" id="skillImagePreview">
                        <img src="" id="skillPreviewImage" alt="New skill preview">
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
                        Update Skill
                    </button>
                </div>

            </div>
        </form>
    </div>
@stop

@section('js')
    <script src="{{ asset('js/backend/skill_page/form_part/form.js') }}"></script>
@stop
