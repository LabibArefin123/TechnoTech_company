@extends('adminlte::page')

@section('title', 'Contact Cards')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/contact_card/index_page/index_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/contact_card/index_page/index_summary.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/contact_card/index_page/index_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/contact_card/index_page/index_actions.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/contact_card/index_page/index_resp.css') }}">
@stop

@section('content')
    <div class="contact-index-header">
        <div class="contact-header-content">
            <div class="contact-header-icon">
                <i class="fas fa-address-card"></i>
            </div>

            <div>
                <h1>Contact Cards</h1>
                <p>Manage your website contact information cards.</p>
            </div>
        </div>

        <a href="{{ route('contact_cards.create') }}" class="contact-add-btn">
            <i class="fas fa-plus"></i>
            <span>Add Contact Card</span>
        </a>
    </div>
    <div class="contact-index-page">

        {{-- Summary --}}
        <div class="contact-summary-grid">

            <div class="contact-summary-card">
                <div class="contact-summary-icon total">
                    <i class="fas fa-layer-group"></i>
                </div>
                <div>
                    <span>Total Cards</span>
                    <h3>{{ $cards->count() }}</h3>
                </div>
            </div>

            <div class="contact-summary-card">
                <div class="contact-summary-icon active">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <span>Active Cards</span>
                    <h3>{{ $cards->where('status', 1)->count() }}</h3>
                </div>
            </div>

            <div class="contact-summary-card">
                <div class="contact-summary-icon inactive">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div>
                    <span>Inactive Cards</span>
                    <h3>{{ $cards->where('status', 0)->count() }}</h3>
                </div>
            </div>

        </div>

        {{-- Main Table --}}
        <div class="contact-table-card">

            <div class="contact-table-header">
                <div>
                    <h4>All Contact Cards</h4>
                    <p>View and manage your contact card records.</p>
                </div>

                <div class="contact-record-count">
                    <i class="fas fa-list"></i>
                    {{ $cards->count() }} Records
                </div>
            </div>

            <div class="table-responsive">
                <table class="table contact-table">
                    <thead>
                        <tr>
                            <th width="6%">#</th>
                            <th width="13%">Image</th>
                            <th>Title</th>
                            <th width="13%">Type</th>
                            <th>Value</th>
                            <th width="12%">Status</th>
                            <th width="19%">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($cards as $key => $card)
                            <tr>
                                <td>
                                    <span class="contact-row-number">
                                        {{ $loop->iteration }}
                                    </span>
                                </td>

                                <td>
                                    <div class="contact-image-wrapper">
                                        @if ($card->image)
                                            <img src="{{ asset($card->image) }}" alt="{{ $card->title }}"
                                                data-global-image="{{ asset($card->image) }}"
                                                data-caption="{{ $card->title }}" class="contact-card-image">
                                        @else
                                            <div class="contact-image-placeholder">
                                                <i class="fas fa-image"></i>
                                            </div>
                                        @endif
                                    </div>
                                </td>

                                <td>
                                    <div class="contact-title-cell">
                                        <strong>{{ $card->title }}</strong>
                                        <small>Contact Card #{{ $card->id }}</small>
                                    </div>
                                </td>

                                <td>
                                    <span class="contact-type-badge">
                                        {{ ucfirst($card->type) }}
                                    </span>
                                </td>

                                <td>
                                    <div class="contact-value-cell">
                                        {{ $card->value }}
                                    </div>
                                </td>

                                <td>
                                    @if ($card->status)
                                        <span class="contact-status active">
                                            <span></span> Active
                                        </span>
                                    @else
                                        <span class="contact-status inactive">
                                            <span></span> Inactive
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="contact-action-group">

                                        <a href="{{ route('contact_cards.show', $card->id) }}"
                                            class="contact-action-btn action-view" title="View Details">
                                            View
                                        </a>

                                        <a href="{{ route('contact_cards.edit', $card->id) }}"
                                            class="contact-action-btn action-edit" title="Edit Contact Card">
                                            Edit
                                        </a>

                                        <form action="{{ route('contact_cards.destroy', $card->id) }}" method="POST"
                                            class="d-inline delete-form">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="contact-action-btn action-delete delete-confirm"
                                                title="Delete Contact Card">
                                                Delete
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="contact-empty-state">
                                        <div class="contact-empty-icon">
                                            <i class="fas fa-address-card"></i>
                                        </div>
                                        <h4>No Contact Cards Found</h4>
                                        <p>Start by adding your first contact card.</p>

                                        <a href="{{ route('contact_cards.create') }}" class="contact-add-btn">
                                            <i class="fas fa-plus"></i>
                                            Add Contact Card
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($cards->count())
                <div class="contact-table-footer">
                    <span>
                        Showing {{ $cards->count() }} contact card(s)
                    </span>
                </div>
            @endif

        </div>

    </div>

@stop


@section('js')
    <script src="{{ asset('js/contact_cards/delete_confirm.js') }}"></script>
@stop
