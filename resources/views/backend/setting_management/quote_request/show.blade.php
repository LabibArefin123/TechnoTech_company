
@extends('adminlte::page')

@section('title', 'Quote Request Details')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/quote_request/show_page/show_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/quote_request/show_page/show_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/quote_request/show_page/show_details.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/quote_request/show_page/show_summary.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/quote_request/show_page/show_resp.css') }}">
@stop

@section('content')
    <div class="quote-show-page">

        <div class="quote-show-header">
            <div class="quote-show-heading">
                <div class="quote-show-header-icon">
                    <i class="fas fa-file-invoice"></i>
                </div>
                <div>
                    <span>QUOTE MANAGEMENT</span>
                    <h1>Quote Request Details</h1>
                    <p>Review the customer's project inquiry and contact information.</p>
                </div>
            </div>

            <div class="quote-show-actions">
                <a href="{{ route('quote_requests.index') }}" class="quote-show-btn quote-back-btn">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
                <a href="{{ route('quote_requests.edit', $quote->id) }}" class="quote-show-btn quote-edit-btn">
                    <i class="fas fa-edit"></i> Edit Request
                </a>
            </div>
        </div>

        <div class="quote-show-summary">
            <div class="quote-summary-item">
                <div class="quote-summary-icon blue"><i class="fas fa-hashtag"></i></div>
                <div>
                    <span>Quote ID</span>
                    <strong>#{{ $quote->id }}</strong>
                </div>
            </div>

            <div class="quote-summary-item">
                <div class="quote-summary-icon green"><i class="fas fa-user"></i></div>
                <div>
                    <span>Customer</span>
                    <strong>{{ $quote->name }}</strong>
                </div>
            </div>

            <div class="quote-summary-item">
                <div class="quote-summary-icon orange"><i class="fas fa-calendar-alt"></i></div>
                <div>
                    <span>Requested Date</span>
                    <strong>{{ optional($quote->created_at)->format('d M Y') ?? 'N/A' }}</strong>
                    <small>{{ optional($quote->created_at)->format('h:i A') }}</small>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="quote-show-alert">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        <div class="quote-show-grid">
            <div class="quote-show-main">
                <section class="quote-show-card">
                    <div class="quote-show-card-header">
                        <div class="quote-section-icon"><i class="fas fa-address-card"></i></div>
                        <div>
                            <h3>Customer Information</h3>
                            <p>Contact details provided with the request</p>
                        </div>
                    </div>

                    <div class="quote-show-card-body">
                        <div class="quote-info-grid">
                            <div class="quote-info-field">
                                <label>Full Name</label>
                                <div><i class="fas fa-user"></i>{{ $quote->name }}</div>
                            </div>

                            <div class="quote-info-field">
                                <label>Phone Number</label>
                                <div><i class="fas fa-phone"></i>{{ $quote->phone }}</div>
                            </div>

                            <div class="quote-info-field">
                                <label>Email Address</label>
                                <div><i class="fas fa-envelope"></i>{{ $quote->email ?: 'Not provided' }}</div>
                            </div>

                            <div class="quote-info-field">
                                <label>Project Type</label>
                                <div><i class="fas fa-layer-group"></i>{{ $quote->project_type ?: 'Not specified' }}</div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="quote-show-card">
                    <div class="quote-show-card-header">
                        <div class="quote-section-icon message-icon"><i class="fas fa-align-left"></i></div>
                        <div>
                            <h3>Project Details</h3>
                            <p>Message submitted by the customer</p>
                        </div>
                    </div>

                    <div class="quote-show-card-body">
                        <div class="quote-message-content">
                            {{ $quote->message ?: 'No project details or message were provided.' }}
                        </div>
                    </div>
                </section>
            </div>

            <aside class="quote-show-sidebar">
                <section class="quote-show-card">
                    <div class="quote-show-card-header">
                        <div class="quote-section-icon date-icon"><i class="fas fa-clock"></i></div>
                        <div>
                            <h3>Request Timeline</h3>
                            <p>Submission information</p>
                        </div>
                    </div>

                    <div class="quote-show-card-body">
                        <div class="quote-timeline">
                            <span class="quote-timeline-dot"></span>
                            <div>
                                <strong>Request Submitted</strong>
                                <p>{{ optional($quote->created_at)->format('d M Y, h:i A') ?? 'N/A' }}</p>
                            </div>
                        </div>

                        @if ($quote->updated_at && $quote->updated_at->gt($quote->created_at))
                            <div class="quote-timeline">
                                <span class="quote-timeline-dot updated"></span>
                                <div>
                                    <strong>Last Updated</strong>
                                    <p>{{ $quote->updated_at->format('d M Y, h:i A') }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </section>

                <div class="quote-show-help">
                    <i class="fas fa-info-circle"></i>
                    <div>
                        <strong>Request Management</strong>
                        <p>You can update customer information or project details using the Edit Request button.</p>
                    </div>
                </div>
            </aside>
        </div>
    </div>
@stop
