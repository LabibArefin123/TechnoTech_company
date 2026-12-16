@extends('adminlte::page')

@section('title', 'Create Activity')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/key_activity/form_part/form_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/key_activity/form_part/form_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/key_activity/form_part/form_fields.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/key_activity/form_part/form_image.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/key_activity/form_part/form_resp.css') }}">
@stop

@section('content')
    <div class="activity-form-header">
        <div class="activity-form-heading">
            <div class="activity-form-heading-icon">
                <i class="fas fa-plus-circle"></i>
            </div>
            <div>
                <h1>Create Activity</h1>
                <p>Add a new key activity to your website.</p>
            </div>
        </div>

        <a href="{{ route('key_activities.index') }}" class="activity-back-btn">
            <i class="fas fa-arrow-left"></i>
            Back to Activities
        </a>
    </div>
    <div class="activity-form-page">

        <form action="{{ route('key_activities.store') }}" method="POST" enctype="multipart/form-data">

            @csrf

            <div class="activity-form-card">

                <div class="activity-form-card-header">
                    <div>
                        <h4><i class="fas fa-edit"></i> Activity Information</h4>
                        <p>Enter the basic information for this activity.</p>
                    </div>
                    <span class="activity-required-note">
                        <span>*</span> Required fields
                    </span>
                </div>

                <div class="activity-form-card-body">

                    <div class="activity-form-section-title">
                        <span class="activity-section-number">01</span>
                        <div>
                            <h5>Basic Information</h5>
                            <p>Provide the activity title and display icon.</p>
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-lg-6 mb-4">
                            <label class="activity-field-label">
                                Activity Title <span>*</span>
                            </label>

                            <input type="text" name="title" value="{{ old('title') }}"
                                class="form-control activity-input @error('title') is-invalid @enderror"
                                placeholder="Enter activity title" required>

                            @error('title')
                                <div class="activity-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-lg-6 mb-4">
                            <label class="activity-field-label">
                                Bootstrap Icon
                            </label>

                            <div class="activity-icon-input-wrapper">
                                <span class="activity-input-icon">
                                    <i class="bi bi-lightning-charge"></i>
                                </span>

                                <input type="text" name="icon" value="{{ old('icon') }}"
                                    class="form-control activity-input @error('icon') is-invalid @enderror"
                                    placeholder="bi-lightning-charge">
                            </div>

                            <small class="activity-field-hint">
                                Example: bi-lightning-charge, bi-gear, bi-building.
                            </small>

                            @error('icon')
                                <div class="activity-error">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <div class="activity-form-divider"></div>

                    <div class="activity-form-section-title">
                        <span class="activity-section-number">02</span>
                        <div>
                            <h5>Display Settings</h5>
                            <p>Configure the activity order and visibility.</p>
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-lg-6 mb-4">
                            <label class="activity-field-label">
                                Display Serial <span>*</span>
                            </label>

                            <input type="number" name="serial" value="{{ old('serial', 1) }}"
                                class="form-control activity-input @error('serial') is-invalid @enderror"
                                placeholder="Enter display order" min="0" required>

                            <small class="activity-field-hint">
                                Lower serial numbers appear first.
                            </small>

                            @error('serial')
                                <div class="activity-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-lg-6 mb-4">
                            <label class="activity-field-label">
                                Activity Status <span>*</span>
                            </label>

                            <select name="status" class="form-control activity-input @error('status') is-invalid @enderror"
                                required>

                                <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>
                                    Inactive
                                </option>

                            </select>

                            <small class="activity-field-hint">
                                Inactive activities will not be displayed publicly.
                            </small>

                            @error('status')
                                <div class="activity-error">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <div class="activity-form-divider"></div>

                    <div class="activity-form-section-title">
                        <span class="activity-section-number">03</span>
                        <div>
                            <h5>Media & Description</h5>
                            <p>Upload an activity image and provide its description.</p>
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-12 mb-4">
                            <label class="activity-field-label">
                                Activity Image
                            </label>

                            <div class="activity-upload-area">
                                <div class="activity-upload-icon">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                </div>

                                <div class="activity-upload-content">
                                    <h6>Choose Activity Image</h6>
                                    <p>Upload an image to represent this activity.</p>

                                    <input type="file" name="image"
                                        class="form-control activity-file-input @error('image') is-invalid @enderror"
                                        accept="image/*">

                                    <small>Supported formats: JPG, JPEG, PNG, WEBP.</small>
                                </div>
                            </div>

                            @error('image')
                                <div class="activity-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 mb-3">
                            <label class="activity-field-label">
                                Activity Description
                            </label>

                            <textarea name="description" rows="5"
                                class="form-control activity-textarea @error('description') is-invalid @enderror"
                                placeholder="Write a detailed description of this activity...">{{ old('description') }}</textarea>

                            @error('description')
                                <div class="activity-error">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                </div>

                <div class="activity-form-footer">
                    <a href="{{ route('key_activities.index') }}" class="activity-cancel-btn">
                        Cancel
                    </a>

                    <button type="submit" class="activity-submit-btn">
                        <i class="fas fa-save"></i>
                        Save Activity
                    </button>
                </div>

            </div>

        </form>

    </div>

@stop
