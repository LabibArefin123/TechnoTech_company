@extends('adminlte::page')

@section('title', 'Add About Section')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/about_page/form_part/form_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/about_page/form_part/form_card.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/about_page/form_part/form_fields.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/about_page/form_part/form_upload.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/about_page/form_part/form_resp.css') }}">
@stop

@section('content')
    <div class="about-form-heading">
        <div>
            <span class="about-heading-eyebrow">CONTENT MANAGEMENT</span>
            <h3>Add About Section</h3>
            <p>Create and manage your website's about content.</p>
        </div>

        <a href="{{ route('about_sections.index') }}" class="about-back-btn">
            <i class="fas fa-arrow-left"></i>
            <span>Back to List</span>
        </a>
    </div>
    <div class="about-form-page">

        @if ($errors->any())
            <div class="about-validation-alert">
                <div class="about-alert-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div>
                    <strong>Please review the following errors</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form action="{{ route('about_sections.store') }}" method="POST" enctype="multipart/form-data"
            id="aboutSectionForm">
            @csrf

            {{-- Basic Information --}}
            <div class="about-form-card">
                <div class="about-card-heading">
                    <div class="about-card-heading-icon">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <div>
                        <h5>Basic Information</h5>
                        <p>Provide the main heading and introductory content.</p>
                    </div>
                </div>

                <div class="about-card-body">
                    <div class="row">
                        <div class="col-lg-6 form-field">
                            <label for="title">Section Title <span class="required">*</span></label>
                            <input type="text" id="title" name="title"
                                class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}"
                                placeholder="Enter section title" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-lg-6 form-field">
                            <label for="tagline">Tagline</label>
                            <input type="text" id="tagline" name="tagline" class="form-control"
                                value="{{ old('tagline') }}" placeholder="Enter a short tagline">
                        </div>

                        <div class="col-12 form-field">
                            <label for="paragraph_1">Paragraph 1 <span class="required">*</span></label>
                            <textarea id="paragraph_1" name="paragraph_1" class="form-control @error('paragraph_1') is-invalid @enderror"
                                rows="4" placeholder="Write the first about paragraph..." required>{{ old('paragraph_1') }}</textarea>
                            @error('paragraph_1')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 form-field">
                            <label for="paragraph_2">Paragraph 2</label>
                            <textarea id="paragraph_2" name="paragraph_2" class="form-control" rows="4"
                                placeholder="Write the second about paragraph...">{{ old('paragraph_2') }}</textarea>
                        </div>

                        <div class="col-12 form-field mb-0">
                            <label for="paragraph_3">Paragraph 3</label>
                            <textarea id="paragraph_3" name="paragraph_3" class="form-control" rows="4"
                                placeholder="Write the third about paragraph...">{{ old('paragraph_3') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Mission and Vision --}}
            <div class="about-form-card">
                <div class="about-card-heading">
                    <div class="about-card-heading-icon mission-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <div>
                        <h5>Mission & Vision</h5>
                        <p>Define the organization's mission and future direction.</p>
                    </div>
                </div>

                <div class="about-card-body">
                    <div class="row">
                        <div class="col-lg-6 form-field">
                            <label for="mission_title">Mission Title</label>
                            <input type="text" id="mission_title" name="mission_title" class="form-control"
                                value="{{ old('mission_title') }}" placeholder="Enter mission title">
                        </div>

                        <div class="col-lg-6 form-field">
                            <label for="vision_title">Vision Title</label>
                            <input type="text" id="vision_title" name="vision_title" class="form-control"
                                value="{{ old('vision_title') }}" placeholder="Enter vision title">
                        </div>

                        <div class="col-lg-6 form-field mb-0">
                            <label for="mission_text">Mission Description</label>
                            <textarea id="mission_text" name="mission_text" class="form-control" rows="5"
                                placeholder="Describe your organization's mission...">{{ old('mission_text') }}</textarea>
                        </div>

                        <div class="col-lg-6 form-field mb-0">
                            <label for="vision_text">Vision Description</label>
                            <textarea id="vision_text" name="vision_text" class="form-control" rows="5"
                                placeholder="Describe your organization's vision...">{{ old('vision_text') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Images --}}
            <div class="about-form-card">
                <div class="about-card-heading">
                    <div class="about-card-heading-icon image-icon">
                        <i class="fas fa-images"></i>
                    </div>
                    <div>
                        <h5>Section Images</h5>
                        <p>Upload the images that will appear on your about section.</p>
                    </div>
                </div>

                <div class="about-card-body">
                    <div class="row">
                        <div class="col-lg-6 form-field">
                            <label for="image_1">Image 1 <span class="required">*</span></label>

                            <div class="about-upload-box">
                                <div class="about-upload-preview" id="previewBox1">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <span>Image Preview</span>
                                </div>

                                <input type="file" name="image_1" id="image_1"
                                    class="form-control @error('image_1') is-invalid @enderror" accept="image/*" required>

                                <small>Choose an image for the first position.</small>
                                @error('image_1')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-lg-6 form-field">
                            <label for="image_2">Image 2 <span class="required">*</span></label>

                            <div class="about-upload-box">
                                <div class="about-upload-preview" id="previewBox2">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <span>Image Preview</span>
                                </div>

                                <input type="file" name="image_2" id="image_2"
                                    class="form-control @error('image_2') is-invalid @enderror" accept="image/*" required>

                                <small>Choose an image for the second position.</small>
                                @error('image_2')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Publishing --}}
            <div class="about-form-card">
                <div class="about-card-heading">
                    <div class="about-card-heading-icon status-icon">
                        <i class="fas fa-toggle-on"></i>
                    </div>
                    <div>
                        <h5>Publishing Settings</h5>
                        <p>Choose whether this section should be visible on your website.</p>
                    </div>
                </div>

                <div class="about-card-body">
                    <div class="about-status-control">
                        <div>
                            <strong>Section Status</strong>
                            <p>Active sections can be displayed on the frontend.</p>
                        </div>

                        <select name="status" id="status" class="form-control">
                            <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('status') === '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Form Actions --}}
            <div class="about-form-actions">
                <a href="{{ route('about_sections.index') }}" class="about-cancel-btn">
                    Cancel
                </a>

                <button type="submit" class="about-submit-btn">
                    <i class="fas fa-save"></i>
                    Save About Section
                </button>
            </div>

        </form>
    </div>
@stop

@section('js')
    <script src="{{ asset('js/backend/about_page/form_part/form_image_preview.js') }}"></script>
@stop
