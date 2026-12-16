@extends('adminlte::page')

@section('title', 'View Contact Card')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/contact_card/show_page/show_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/contact_card/show_page/show_overview.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/contact_card/show_page/show_details.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/contact_card/show_page/show_resp.css') }}">
@stop

@section('content')
    <div class="contact-show-header">
        <div class="contact-show-heading">
            <div class="contact-show-heading-icon">
                <i class="fas fa-address-card"></i>
            </div>
            <div>
                <h1>Contact Card Details</h1>
                <p>View the complete information for this contact card.</p>
            </div>
        </div>

        <div class="contact-show-header-actions">
            <a href="{{ route('contact_cards.edit', $card->id) }}" class="contact-show-edit-btn">
                <i class="fas fa-edit"></i>
                Edit Card
            </a>

            <a href="{{ route('contact_cards.index') }}" class="contact-show-back-btn">
                <i class="fas fa-arrow-left"></i>
                Back
            </a>
        </div>
    </div>
    <div class="contact-show-page">

        <div class="contact-show-summary">
            <div class="contact-show-summary-main">
                <div class="contact-show-avatar">
                    @if ($card->image)
                        <img src="{{ asset($card->image) }}" alt="{{ $card->title }}"
                            data-global-image="{{ asset($card->image) }}" data-caption="{{ $card->title }}">
                    @else
                        <i class="fas fa-address-card"></i>
                    @endif
                </div>

                <div class="contact-show-summary-text">
                    <span class="contact-show-eyebrow">CONTACT CARD #{{ $card->id }}</span>
                    <h2>{{ $card->title }}</h2>
                    <p>{{ ucfirst($card->type) }} Contact Information</p>
                </div>
            </div>

            @if ($card->status)
                <span class="contact-show-status active">
                    <span></span> Active
                </span>
            @else
                <span class="contact-show-status inactive">
                    <span></span> Inactive
                </span>
            @endif
        </div>

        <div class="row">
            <div class="col-lg-8 mb-4">
                <div class="contact-show-card h-100">
                    <div class="contact-show-card-header">
                        <div>
                            <h4>Contact Information</h4>
                            <p>Saved details for this contact card.</p>
                        </div>
                        <i class="fas fa-info-circle"></i>
                    </div>

                    <div class="contact-show-card-body">

                        <div class="contact-detail-item">
                            <div class="contact-detail-icon">
                                <i class="fas fa-heading"></i>
                            </div>
                            <div class="contact-detail-content">
                                <span>Card Title</span>
                                <strong>{{ $card->title }}</strong>
                            </div>
                        </div>

                        <div class="contact-detail-item">
                            <div class="contact-detail-icon">
                                <i class="fas fa-list-alt"></i>
                            </div>
                            <div class="contact-detail-content">
                                <span>Contact Type</span>
                                <strong>{{ ucfirst($card->type) }}</strong>
                            </div>
                        </div>

                        <div class="contact-detail-item">
                            <div class="contact-detail-icon">
                                @if ($card->type === 'email')
                                    <i class="fas fa-envelope"></i>
                                @elseif ($card->type === 'phone')
                                    <i class="fas fa-phone-alt"></i>
                                @else
                                    <i class="fas fa-map-marker-alt"></i>
                                @endif
                            </div>
                            <div class="contact-detail-content">
                                <span>Contact Value</span>
                                <strong class="contact-detail-value">{{ $card->value }}</strong>
                            </div>
                        </div>

                        <div class="contact-detail-item">
                            <div class="contact-detail-icon">
                                <i class="fas fa-toggle-on"></i>
                            </div>
                            <div class="contact-detail-content">
                                <span>Publication Status</span>
                                <strong>{{ $card->status ? 'Active' : 'Inactive' }}</strong>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-lg-4 mb-4">
                <div class="contact-show-card h-100">
                    <div class="contact-show-card-header">
                        <div>
                            <h4>Card Image</h4>
                            <p>Image associated with this card.</p>
                        </div>
                        <i class="fas fa-image"></i>
                    </div>

                    <div class="contact-show-image-area">
                        @if ($card->image)
                            <img src="{{ asset($card->image) }}" alt="{{ $card->title }}"
                                data-global-image="{{ asset($card->image) }}" data-caption="{{ $card->title }}">
                        @else
                            <div class="contact-show-no-image">
                                <i class="far fa-image"></i>
                                <span>No image uploaded</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="contact-show-footer">
            <a href="{{ route('contact_cards.index') }}" class="contact-show-back-btn">
                <i class="fas fa-arrow-left"></i>
                Back to Contact Cards
            </a>

            <a href="{{ route('contact_cards.edit', $card->id) }}" class="contact-show-edit-btn">
                <i class="fas fa-edit"></i>
                Edit Contact Card
            </a>
        </div>

    </div>
@stop
