@extends('adminlte::page')

@section('title', 'Key Activities')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/key_activity/index_page/index_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/key_activity/index_page/index_summary.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/key_activity/index_page/index_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/key_activity/index_page/index_actions.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/key_activity/index_page/index_resp.css') }}">
@stop

@section('content')
    <div class="key-activities-header">
        <div class="key-header-content">
            <div class="key-header-icon">
                <i class="fas fa-tasks"></i>
            </div>

            <div>
                <h1>Key Activities</h1>
                <p>Manage and organize your website's key activities.</p>
            </div>
        </div>

        <a href="{{ route('key_activities.create') }}" class="key-add-btn">
            <i class="fas fa-plus"></i>
            <span>Add Activity</span>
        </a>
    </div>

    <div class="key-activities-page">
        {{-- Summary --}}
        <div class="key-summary-grid">
            <div class="key-summary-card">
                <div class="key-summary-icon total">
                    <i class="fas fa-layer-group"></i>
                </div>
                <div>
                    <span>Total Activities</span>
                    <h3>{{ $activities->count() }}</h3>
                </div>
            </div>

            <div class="key-summary-card">
                <div class="key-summary-icon active">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <span>Active Activities</span>
                    <h3>{{ $activities->where('status', 1)->count() }}</h3>
                </div>
            </div>

            <div class="key-summary-card">
                <div class="key-summary-icon inactive">
                    <i class="fas fa-pause-circle"></i>
                </div>
                <div>
                    <span>Inactive Activities</span>
                    <h3>{{ $activities->where('status', 0)->count() }}</h3>
                </div>
            </div>

        </div>

        {{-- Main Table --}}
        <div class="key-table-card">

            <div class="key-table-header">
                <div>
                    <h4>Activity Records</h4>
                    <p>View and manage all key activities from here.</p>
                </div>

                <div class="key-record-count">
                    <i class="fas fa-list-ul"></i>
                    {{ $activities->count() }} Records
                </div>
            </div>

            <div class="key-table-responsive">
                <table class="table key-activities-table">
                    <thead>
                        <tr>
                            <th class="text-center">#</th>
                            <th>Activity Image</th>
                            <th>Activity Details</th>
                            <th>Icon</th>
                            <th class="text-center">Serial</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($activities as $key => $item)
                            <tr>
                                <td class="text-center">
                                    <span class="key-row-number">{{ $loop->iteration }}</span>
                                </td>

                                <td>
                                    <div class="key-image-wrapper">
                                        <img src="{{ $item->image
                                            ? asset('uploads/images/welcome_page/key_activities/' . $item->image)
                                            : asset('uploads/images/default.jpg') }}"
                                            data-global-image="{{ asset('uploads/images/welcome_page/key_activities/' . $item->image) }}"
                                            data-caption="{{ $item->title }}" alt="{{ $item->title }}"
                                            class="key-activity-image">
                                    </div>
                                </td>

                                <td>
                                    <div class="key-activity-info">
                                        <strong>{{ $item->title }}</strong>
                                        <small>Activity #{{ $item->id }}</small>
                                    </div>
                                </td>

                                <td>
                                    <div class="key-icon-info">
                                        <span class="key-icon-preview">
                                            <i class="bi {{ $item->icon }}"></i>
                                        </span>
                                        <span class="key-icon-name">{{ $item->icon ?: 'Not assigned' }}</span>
                                    </div>
                                </td>

                                <td class="text-center">
                                    <span class="key-serial-badge">{{ $item->serial }}</span>
                                </td>

                                <td class="text-center">
                                    @if ($item->status)
                                        <span class="key-status active">
                                            <span></span> Active
                                        </span>
                                    @else
                                        <span class="key-status inactive">
                                            <span></span> Inactive
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="key-action-group">

                                        <a href="{{ route('key_activities.show', $item->id) }}" class="key-action-btn view"
                                            title="View Activity">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        <a href="{{ route('key_activities.edit', $item->id) }}" class="key-action-btn edit"
                                            title="Edit Activity">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('key_activities.destroy', $item->id) }}" method="POST"
                                            class="key-delete-form"
                                            onsubmit="return confirm('Are you sure you want to delete this activity?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="key-action-btn delete" title="Delete Activity">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="key-empty-state">
                                        <div class="key-empty-icon">
                                            <i class="fas fa-tasks"></i>
                                        </div>
                                        <h4>No Activities Found</h4>
                                        <p>Start by adding your first key activity.</p>

                                        <a href="{{ route('key_activities.create') }}" class="key-empty-btn">
                                            <i class="fas fa-plus"></i>
                                            Add First Activity
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="key-table-footer">
                <span>
                    Showing {{ $activities->count() }} activities
                </span>
                <span>
                    <i class="fas fa-shield-alt"></i>
                    Activity Management
                </span>
            </div>

        </div>

    </div>

@stop
