@extends('adminlte::page')

@section('title', 'Edit Organization')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/form_part/form_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/form_part/form_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/form_part/form_fields.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/form_part/form_upload.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/form_part/form_resp.css') }}">
@stop

@section('content')
    <div class="organization-form-header">
        <div class="organization-form-header-content">
            <div class="organization-form-header-icon">
                <i class="fas fa-edit"></i>
            </div>

            <div>
                <h1>Edit Organization</h1>
                <p>Update organization details, contact information and branding.</p>
            </div>
        </div>

        <a href="{{ route('organizations.index') }}" class="organization-form-back-btn">
            <i class="fas fa-arrow-left"></i>
            Back to Organizations
        </a>
    </div>
    <form action="{{ route('organizations.update', $organization->id) }}" method="POST" enctype="multipart/form-data"
        data-confirm="edit" id="organizationEditForm">

        @csrf
        @method('PUT')

        <div class="organization-form-card">

            <div class="organization-form-card-header">
                <div>
                    <h5><i class="fas fa-edit"></i> Update Organization Information</h5>
                    <p>Modify the organization's existing information below.</p>
                </div>

                <span class="organization-required-note">
                    <span>*</span> Required fields
                </span>
            </div>

            <div class="organization-form-body">

                {{-- Basic Information --}}
                <div class="organization-form-section">
                    <div class="organization-section-heading">
                        <div class="organization-section-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <div>
                            <h6>Basic Information</h6>
                            <p>Update organization name, identity and branding details.</p>
                        </div>
                    </div>

                    <div class="row">

                        <div class="form-group col-md-6 mb-4">
                            <label for="name">
                                Organization Name <span class="required">*</span>
                            </label>
                            <input type="text" name="name" id="name"
                                value="{{ old('name', $organization->name) }}"
                                class="form-control organization-input @error('name') is-invalid @enderror"
                                placeholder="Enter organization name" required>
                            @error('name')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group col-md-6 mb-4">
                            <label for="organization_logo_name">
                                Organization Short Name <span class="required">*</span>
                            </label>
                            <input type="text" name="organization_logo_name" id="organization_logo_name"
                                value="{{ old('organization_logo_name', $organization->organization_logo_name) }}"
                                class="form-control organization-input @error('organization_logo_name') is-invalid @enderror"
                                placeholder="Enter short or logo name" required>
                            @error('organization_logo_name')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group col-md-6 mb-4">
                            <label for="organization_location">
                                Organization Location <span class="required">*</span>
                            </label>
                            <input type="text" name="organization_location" id="organization_location"
                                value="{{ old('organization_location', $organization->organization_location) }}"
                                class="form-control organization-input @error('organization_location') is-invalid @enderror"
                                placeholder="Enter organization location" required>
                            @error('organization_location')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group col-md-6 mb-4">
                            <label for="organization_slogan">
                                Organization Slogan <span class="required">*</span>
                            </label>
                            <input type="text" name="organization_slogan" id="organization_slogan"
                                value="{{ old('organization_slogan', $organization->organization_slogan) }}"
                                class="form-control organization-input @error('organization_slogan') is-invalid @enderror"
                                placeholder="Enter organization slogan" required>
                            @error('organization_slogan')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="organization-form-divider"></div>

                {{-- Contact Information --}}
                <div class="organization-form-section">
                    <div class="organization-section-heading">
                        <div class="organization-section-icon contact">
                            <i class="fas fa-address-book"></i>
                        </div>
                        <div>
                            <h6>Contact Information</h6>
                            <p>Update mobile and landline contact numbers.</p>
                        </div>
                    </div>

                    <div class="row">

                        <div class="form-group col-md-6 mb-4">
                            <label for="phone_1">Mobile Phone 1</label>
                            <input type="text" name="phone_1" id="phone_1"
                                value="{{ old('phone_1', $organization->phone_1) }}"
                                class="form-control organization-input @error('phone_1') is-invalid @enderror"
                                placeholder="e.g. 01XXXXXXXXX">
                            @error('phone_1')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group col-md-6 mb-4">
                            <label for="phone_2">Mobile Phone 2</label>
                            <input type="text" name="phone_2" id="phone_2"
                                value="{{ old('phone_2', $organization->phone_2) }}"
                                class="form-control organization-input @error('phone_2') is-invalid @enderror"
                                placeholder="e.g. 01XXXXXXXXX">
                            @error('phone_2')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group col-md-6 mb-4">
                            <label for="land_phone_1">Land Phone 1</label>
                            <input type="text" name="land_phone_1" id="land_phone_1"
                                value="{{ old('land_phone_1', $organization->land_phone_1) }}"
                                class="form-control organization-input @error('land_phone_1') is-invalid @enderror"
                                placeholder="e.g. 02XXXXXXXX">
                            @error('land_phone_1')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group col-md-6 mb-4">
                            <label for="land_phone_2">Land Phone 2</label>
                            <input type="text" name="land_phone_2" id="land_phone_2"
                                value="{{ old('land_phone_2', $organization->land_phone_2) }}"
                                class="form-control organization-input @error('land_phone_2') is-invalid @enderror"
                                placeholder="e.g. 02XXXXXXXX">
                            @error('land_phone_2')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="organization-form-divider"></div>

                {{-- Logo --}}
                <div class="organization-form-section">
                    <div class="organization-section-heading">
                        <div class="organization-section-icon upload">
                            <i class="fas fa-image"></i>
                        </div>
                        <div>
                            <h6>Organization Logo</h6>
                            <p>Replace the existing logo or keep the current file.</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-7">

                            <div class="form-group mb-3">
                                <label for="organization_picture">Upload New Logo</label>

                                <input type="file" name="organization_picture" id="organization_picture"
                                    accept=".jpg,.jpeg,.png,.webp,.pdf"
                                    class="form-control organization-input @error('organization_picture') is-invalid @enderror">

                                @error('organization_picture')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror

                                <small class="organization-input-help">
                                    Supported formats: JPG, JPEG, PNG, WEBP and PDF.
                                    Leave empty to retain the current file.
                                </small>
                            </div>

                            <div class="organization-upload-preview" id="organizationUploadPreview">
                                <div class="organization-preview-placeholder">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <span>New file preview will appear here.</span>
                                </div>
                            </div>

                        </div>

                        <div class="col-lg-5">
                            <div class="organization-current-file">
                                <div class="organization-current-file-heading">
                                    <i class="fas fa-file-image"></i>
                                    Current Organization File
                                </div>

                                @if ($organizationFilePath)
                                    @if ($organizationFileType === 'pdf')
                                        <div class="organization-current-pdf">
                                            <i class="fas fa-file-pdf"></i>
                                            <span>Current PDF document</span>
                                            <a href="{{ $organizationFilePath }}" target="_blank">
                                                View Document
                                                <i class="fas fa-external-link-alt"></i>
                                            </a>
                                        </div>
                                    @else
                                        <a href="{{ $organizationFilePath }}" target="_blank"
                                            class="organization-current-logo-link">
                                            <img src="{{ $organizationFilePath }}" alt="Current Organization Logo"
                                                class="organization-current-logo">
                                        </a>
                                        <a href="{{ $organizationFilePath }}" target="_blank"
                                            class="organization-current-file-link">
                                            <i class="fas fa-external-link-alt"></i>
                                            View Full Logo
                                        </a>
                                    @endif
                                @else
                                    <div class="organization-current-file-empty">
                                        <i class="fas fa-exclamation-circle"></i>
                                        <span>Current file not found.</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Footer --}}
            <div class="organization-form-footer">
                <a href="{{ route('organizations.index') }}" class="organization-cancel-btn">
                    Cancel
                </a>

                <button type="submit" class="organization-submit-btn">
                    <i class="fas fa-save"></i>
                    Update Organization
                </button>
            </div>

        </div>

    </form>

@stop


@section('js')
    <script src="{{ asset('js/backend/organization_page/form_part/organization_form.js') }}"></script>
@stop
