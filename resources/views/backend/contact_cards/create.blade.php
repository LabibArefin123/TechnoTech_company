@extends('adminlte::page')

@section('title', 'Create Contact Card')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/contact_card/form_part/form_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/contact_card/form_part/form_card.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/contact_card/form_part/form_fields.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/contact_card/form_part/form_upload.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/contact_card/form_part/form_resp.css') }}">
@stop

@section('content')
    <div class="contact-form-header">
        <div class="contact-form-heading">
            <div class="contact-form-heading-icon">
                <i class="fas fa-address-card"></i>
            </div>
            <div>
                <h1>Create Contact Card</h1>
                <p>Add a new contact information card to your website.</p>
            </div>
        </div>

        <a href="{{ route('contact_cards.index') }}" class="contact-back-btn">
            <i class="fas fa-arrow-left"></i>
            Back to Contact Cards
        </a>
    </div>
    <div class="contact-form-page">

        @if ($errors->any())
            <div class="contact-validation-alert">
                <div class="contact-alert-icon">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div>
                    <strong>Please check the following fields:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form action="{{ route('contact_cards.store') }}" method="POST">
            @csrf

            <div class="contact-form-card">

                <div class="contact-form-card-header">
                    <div>
                        <h4>Contact Information</h4>
                        <p>Enter the details that will appear on your contact card.</p>
                    </div>
                    <span class="contact-form-step">New Record</span>
                </div>

                <div class="contact-form-card-body">

                    <div class="row">
                        <div class="col-lg-6 mb-4">
                            <label for="title" class="contact-field-label">
                                Card Title <span>*</span>
                            </label>
                            <input type="text" name="title" id="title"
                                class="form-control contact-form-control @error('title') is-invalid @enderror"
                                value="{{ old('title') }}" placeholder="e.g. Customer Support" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="contact-field-help">Enter a clear title for this contact card.</small>
                        </div>

                        <div class="col-lg-6 mb-4">
                            <label for="type" class="contact-field-label">
                                Contact Type <span>*</span>
                            </label>
                            <select name="type" id="type"
                                class="form-control contact-form-control @error('type') is-invalid @enderror" required>
                                <option value="email" {{ old('type', 'email') == 'email' ? 'selected' : '' }}>Email
                                </option>
                                <option value="phone" {{ old('type') == 'phone' ? 'selected' : '' }}>Phone</option>
                                <option value="address" {{ old('type') == 'address' ? 'selected' : '' }}>Address</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="contact-field-help">Choose the type of contact information.</small>
                        </div>

                        <div class="col-lg-6 mb-4">
                            <label for="value" class="contact-field-label">
                                Contact Value <span>*</span>
                            </label>
                            <input type="text" name="value" id="value"
                                class="form-control contact-form-control @error('value') is-invalid @enderror"
                                value="{{ old('value') }}" placeholder="Enter email, phone number or address" required>
                            @error('value')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="contact-field-help">Provide the actual contact detail.</small>
                        </div>

                        <div class="col-lg-6 mb-4">
                            <label for="status" class="contact-field-label">
                                Publication Status <span>*</span>
                            </label>
                            <select name="status" id="status"
                                class="form-control contact-form-control @error('status') is-invalid @enderror" required>
                                <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="contact-field-help">Choose whether this card should be visible.</small>
                        </div>
                    </div>

                    <div class="contact-form-divider"></div>

                    <div class="contact-image-section">
                        <div class="contact-image-section-heading">
                            <div>
                                <h5>Contact Card Image</h5>
                                <p>Select an image for this contact card.</p>
                            </div>
                            <span class="contact-optional-label">Optional</span>
                        </div>

                        <div class="contact-image-picker">
                            <label for="image_path" class="contact-field-label">Selected Image</label>

                            <div class="input-group">
                                <input type="text" name="image" id="image_path"
                                    class="form-control contact-form-control @error('image') is-invalid @enderror"
                                    value="{{ old('image') }}" placeholder="No image selected" readonly>

                                <button type="button" class="contact-upload-btn" data-bs-toggle="modal"
                                    data-bs-target="#imageUploadModal">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    Browse Image
                                </button>
                            </div>

                            @error('image')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror

                            <small class="contact-field-help">
                                Choose an image from the media uploader.
                            </small>
                        </div>
                    </div>

                </div>

                <div class="contact-form-card-footer">
                    <a href="{{ route('contact_cards.index') }}" class="contact-cancel-btn">
                        Cancel
                    </a>

                    <button type="submit" class="contact-submit-btn">
                        <i class="fas fa-save"></i>
                        Save Contact Card
                    </button>
                </div>

            </div>
        </form>
        @include('backend.contact_cards.partials.image_modal')
    </div>
@stop
