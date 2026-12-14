@extends('adminlte::page')

@section('title', 'Edit Quote Request')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/quote_request/edit_page/edit_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/quote_request/edit_page/edit_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/quote_request/edit_page/edit_components.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/quote_request/edit_page/edit_form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/quote_request/edit_page/edit_resp.css') }}">
@stop

@section('content')
    <div class="quote-edit-page">

        <div class="quote-edit-header">
            <div class="quote-edit-heading">
                <div class="quote-edit-header-icon">
                    <i class="fas fa-edit"></i>
                </div>
                <div>
                    <span>QUOTE MANAGEMENT</span>
                    <h1>Update Quote Request</h1>
                    <p>Modify customer contact information and project details.</p>
                </div>
            </div>

            <a href="{{ route('quote_requests.show', $quote->id) }}" class="quote-edit-back">
                <i class="fas fa-arrow-left"></i> Back to Details
            </a>
        </div>

        @if ($errors->any())
            <div class="quote-edit-errors">
                <strong><i class="fas fa-exclamation-circle"></i> Please correct the following errors:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('quote_requests.update', $quote->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="quote-edit-layout">
                <div class="quote-edit-main">
                    <section class="quote-edit-card">
                        <div class="quote-edit-card-header">
                            <div class="quote-edit-section-icon">
                                <i class="fas fa-user-edit"></i>
                            </div>
                            <div>
                                <h3>Customer Information</h3>
                                <p>Update the customer's contact details.</p>
                            </div>
                        </div>

                        <div class="quote-edit-card-body">
                            <div class="quote-edit-form-grid">
                                <div class="quote-edit-field">
                                    <label for="name">Full Name <span>*</span></label>
                                    <input type="text" id="name" name="name"
                                        value="{{ old('name', $quote->name) }}" class="@error('name') is-invalid @enderror"
                                        placeholder="Enter customer name" required maxlength="255">
                                    @error('name')
                                        <small class="field-error">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="quote-edit-field">
                                    <label for="phone">Phone Number <span>*</span></label>
                                    <input type="text" id="phone" name="phone"
                                        value="{{ old('phone', $quote->phone) }}"
                                        class="@error('phone') is-invalid @enderror" placeholder="Enter phone number"
                                        required maxlength="20">
                                    @error('phone')
                                        <small class="field-error">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="quote-edit-field">
                                    <label for="email">Email Address</label>
                                    <input type="email" id="email" name="email"
                                        value="{{ old('email', $quote->email) }}"
                                        class="@error('email') is-invalid @enderror" placeholder="customer@example.com">
                                    @error('email')
                                        <small class="field-error">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="quote-edit-field">
                                    <label for="project_type">Project Type</label>
                                    <input type="text" id="project_type" name="project_type"
                                        value="{{ old('project_type', $quote->project_type) }}"
                                        class="@error('project_type') is-invalid @enderror"
                                        placeholder="e.g. Website Development" maxlength="255">
                                    @error('project_type')
                                        <small class="field-error">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="quote-edit-card">
                        <div class="quote-edit-card-header">
                            <div class="quote-edit-section-icon message">
                                <i class="fas fa-align-left"></i>
                            </div>
                            <div>
                                <h3>Project Details</h3>
                                <p>Update the customer's message or project requirements.</p>
                            </div>
                        </div>

                        <div class="quote-edit-card-body">
                            <div class="quote-edit-field">
                                <label for="message">Project Message</label>
                                <textarea id="message" name="message" rows="7" class="@error('message') is-invalid @enderror"
                                    placeholder="Enter project requirements or customer message...">{{ old('message', $quote->message) }}</textarea>
                                @error('message')
                                    <small class="field-error">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </section>
                </div>

                <aside class="quote-edit-sidebar">
                    <section class="quote-edit-card">
                        <div class="quote-edit-card-header">
                            <div class="quote-edit-section-icon date">
                                <i class="fas fa-info-circle"></i>
                            </div>
                            <div>
                                <h3>Request Information</h3>
                                <p>Record details</p>
                            </div>
                        </div>

                        <div class="quote-edit-card-body">
                            <div class="quote-edit-meta">
                                <span>Quote ID</span>
                                <strong>#{{ $quote->id }}</strong>
                            </div>

                            <div class="quote-edit-meta">
                                <span>Submitted</span>
                                <strong>{{ optional($quote->created_at)->format('d M Y, h:i A') ?? 'N/A' }}</strong>
                            </div>

                            <div class="quote-edit-meta">
                                <span>Last Updated</span>
                                <strong>{{ optional($quote->updated_at)->format('d M Y, h:i A') ?? 'N/A' }}</strong>
                            </div>
                        </div>
                    </section>

                    <div class="quote-edit-note">
                        <i class="fas fa-lightbulb"></i>
                        <div>
                            <strong>Before saving</strong>
                            <p>Make sure the contact details and project information are accurate.</p>
                        </div>
                    </div>
                </aside>
            </div>

            <div class="quote-edit-footer">
                <a href="{{ route('quote_requests.show', $quote->id) }}" class="quote-cancel-btn">
                    Cancel
                </a>

                <button type="submit" class="quote-save-btn">
                    <i class="fas fa-save"></i> Update Quote Request
                </button>
            </div>
        </form>
    </div>
@stop
