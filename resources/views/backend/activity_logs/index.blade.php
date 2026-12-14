@extends('adminlte::page')

@section('title', 'Activity Logs')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/activity_logs/index_page/index_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/activity_logs/index_page/index_filter.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/activity_logs/index_page/index_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/activity_logs/index_page/index_modal.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/activity_logs/index_page/index_resp.css') }}">
@stop

@section('content')
    <div class="activity-page">
        <div class="activity-header">
            <div class="activity-heading">
                <div class="activity-heading-icon">
                    <i class="fas fa-history"></i>
                </div>

                <div>
                    <h4>Activity Logs</h4>
                    <p>Monitor user actions, system changes and application activities. </p>
                </div>
            </div>

            <button type="button" class="activity-filter-toggle" data-toggle="collapse" data-target="#filterSection"
                aria-expanded="false" aria-controls="filterSection">
                <i class="fas fa-sliders-h mr-1"></i>
                Filters
                <i class="fas fa-chevron-down ml-2"></i>
            </button>
        </div>
    </div>
    <div class="activity-page">
        <div class="collapse mb-3" id="filterSection">
            <div class="activity-filter-card">
                <div class="card-body">
                    <div class="filter-title">
                        <i class="fas fa-filter"></i>
                        Filter Activity Records
                    </div>

                    <form id="activityFilterForm">
                        <div class="row">
                            <div class="col-xl-2 col-md-4 col-sm-6">
                                <div class="form-group">
                                    <label for="user">
                                        <i class="fas fa-user mr-1"></i> User
                                    </label>

                                    <select id="user" class="form-control">
                                        <option value="">All Users</option>
                                        @foreach ($users as $id => $name)
                                            <option value="{{ $id }}">
                                                {{ $name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- Model --}}
                            <div class="col-xl-2 col-md-4 col-sm-6">
                                <div class="form-group">
                                    <label for="model">
                                        <i class="fas fa-cube mr-1"></i> Model
                                    </label>

                                    <input type="text" id="model" class="form-control"
                                        placeholder="e.g. User, Patient">
                                </div>
                            </div>

                            <div class="col-xl-2 col-md-4 col-sm-6">
                                <div class="form-group">
                                    <label for="log_name">
                                        <i class="fas fa-layer-group mr-1"></i> Log
                                    </label>

                                    <input type="text" id="log_name" class="form-control" placeholder="Search log name">
                                </div>
                            </div>

                            <div class="col-xl-2 col-md-4 col-sm-6">
                                <div class="form-group">
                                    <label for="from_date">
                                        <i class="fas fa-calendar-alt mr-1"></i> From Date
                                    </label>

                                    <input type="date" id="from_date" class="form-control">
                                </div>
                            </div>

                            <div class="col-xl-2 col-md-4 col-sm-6">
                                <div class="form-group">
                                    <label for="to_date">
                                        <i class="fas fa-calendar-check mr-1"></i> To Date
                                    </label>

                                    <input type="date" id="to_date" class="form-control">
                                </div>
                            </div>

                            <div class="col-xl-2 col-md-4 col-sm-6">
                                <div class="form-group">
                                    <label for="source">
                                        <i class="fas fa-code-branch mr-1"></i> Source
                                    </label>
                                    <select id="source" name="source" class="form-control">
                                        @foreach ($sources as $key => $label)
                                            <option value="{{ $key }}"
                                                {{ request('source', 'real') == $key ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- Description --}}
                            <div class="col-xl-2 col-md-4 col-sm-6">
                                <div class="form-group">
                                    <label for="description">
                                        <i class="fas fa-align-left mr-1"></i> Description
                                    </label>

                                    <input type="text" id="description" class="form-control"
                                        placeholder="Search description">
                                </div>
                            </div>
                        </div>

                        {{-- Filter Actions --}}
                        <div class="d-flex justify-content-end filter-actions">

                            <button type="button" class="btn-reset" id="resetFilterBtn">
                                <i class="fas fa-undo mr-1"></i>
                                Reset
                            </button>

                            <button type="submit" class="btn-filter" id="filterBtn">
                                <i class="fas fa-search mr-1"></i>
                                Apply Filters
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="activity-main-card mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                    <div>
                        <h6 class="activity-section-title">
                            <i class="fas fa-list-ul text-primary mr-1"></i>
                            Activity Records
                        </h6>

                        <p class="activity-section-subtitle">
                            A detailed history of system operations and user activities.
                        </p>
                    </div>

                    <span class="badge badge-light px-3 py-2">
                        <i class="fas fa-shield-alt text-primary mr-1"></i>
                        Audit Trail
                    </span>
                </div>

                <div class="activity-table-wrapper">

                    <table class="table activity-table" id="dataTables">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>User</th>
                                <th>Log</th>
                                <th>Description</th>
                                <th>Model</th>
                                <th>ID</th>
                                <th>Details</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>

        <div class="modal fade" id="propertyModal" tabindex="-1" role="dialog" aria-labelledby="activityDetailsTitle"
            aria-hidden="true">

            <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
                <div class="modal-content">
                    {{-- Modal Header --}}
                    <div class="modal-header">
                        <h5 class="modal-title text-white" id="activityDetailsTitle">
                            <i class="fas fa-database"></i>
                            Activity Details

                        </h5>

                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span>&times;</span>
                        </button>
                    </div>


                    {{-- Modal Body --}}
                    <div class="modal-body">
                        <div class="mb-3">
                            <h6 class="font-weight-bold text-dark mb-1">Change Overview</h6>
                            <small class="text-muted"> Compare the previous and updated record values.</small>
                        </div>

                        <div id="changeHighlight"></div>

                        {{-- JSON Viewer --}}
                        <div class="json-heading">
                            <span>
                                <i class="fas fa-code mr-1 text-primary"></i>
                                Full JSON Properties
                            </span>

                            <span class="text-muted"> JSON</span>
                        </div>

                        <pre id="modalProperties"></pre>
                    </div>


                    {{-- Modal Footer --}}
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" id="copyJSONBtn">
                            <i class="fas fa-copy mr-1"></i>
                            Copy JSON
                        </button>


                        <form id="deleteForm" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash-alt mr-1"></i>

                                Delete Log
                            </button>
                        </form>


                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

@stop

@push('js')
    <script>
        window.activityLogConfig = {
            url: @json(route('activity.logs.index')),
            deleteUrl: @json(route('activity.logs.destroy', '__ID__'))
        };
    </script>

    {{-- Activity Log Modules --}}
    <script src="{{ asset('js/backend/setting_management/activity_logs/index_page/activity-table.js') }}"></script>
    <script src="{{ asset('js/backend/setting_management/activity_logs/index_page/activity-filters.js') }}"></script>
    <script src="{{ asset('js/backend/setting_management/activity_logs/index_page/activity-modal.js') }}"></script>
@endpush
