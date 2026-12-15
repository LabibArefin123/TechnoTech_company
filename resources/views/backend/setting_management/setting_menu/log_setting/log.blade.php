@extends('adminlte::page')

@section('title', 'System Logs')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/log_page/log_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/log_page/log_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/log_page/log_filter.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/log_page/log_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/log_page/log_modal.css') }}">
@stop

@section('content')
    <div class="log-page-header">
        <div class="log-header-left">
            <div class="log-breadcrumb">
                <span>Workspace</span>
                <i class="fas fa-chevron-right"></i>
                <span>Settings</span>
                <i class="fas fa-chevron-right"></i>
                <strong>System Logs</strong>
            </div>

            <div class="log-title-area">
                <div class="log-title-icon">
                    <i class="fas fa-terminal"></i>
                </div>

                <div>
                    <h3>System Logs</h3>
                    <p>Monitor application activity, errors and system events.</p>
                </div>
            </div>
        </div>

        <div class="log-header-right">
            <span class="log-secure-indicator">
                <i class="fas fa-shield-alt"></i>
                Secure Workspace
            </span>

            <a href="{{ route('settings.index') }}" class="log-back-btn">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Settings</span>
            </a>
        </div>
    </div>
    <div class="log-page" id="logPage" data-url="{{ route('settings.logs') }}"
        data-clear-url="{{ route('settings.clearLogs') }}">

        {{-- Overview --}}
        <div class="log-overview">

            <div class="log-overview-card">
                <div class="log-overview-icon log-icon-blue">
                    <i class="fas fa-list-alt"></i>
                </div>
                <div>
                    <span>Total Log Records</span>
                    <h4 id="totalLogCount">--</h4>
                    <small>Application log entries</small>
                </div>
            </div>

            <div class="log-overview-card">
                <div class="log-overview-icon log-icon-red">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div>
                    <span>Error Monitoring</span>
                    <h4 id="errorLogCount">--</h4>
                    <small>Error-level entries</small>
                </div>
            </div>

            <div class="log-overview-card">
                <div class="log-overview-icon log-icon-orange">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div>
                    <span>Warning Events</span>
                    <h4 id="warningLogCount">--</h4>
                    <small>Warning-level entries</small>
                </div>
            </div>

            <div class="log-overview-card">
                <div class="log-overview-icon log-icon-green">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <span>System Status</span>
                    <h4 class="log-status-text">Monitoring</h4>
                    <small>Log monitoring available</small>
                </div>
            </div>

        </div>

        {{-- Main Log Card --}}
        <div class="log-main-card">

            <div class="log-card-header">
                <div class="log-card-heading">
                    <div class="log-card-heading-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>

                    <div>
                        <h5>Application Error Logs</h5>
                        <p>Review and investigate application log records.</p>
                    </div>
                </div>

                <form action="{{ route('settings.clearLogs') }}" method="POST" id="clearLogsForm">
                    @csrf

                    <button type="submit" class="log-clear-btn">
                        <i class="fas fa-trash-alt"></i>
                        Clear All Logs
                    </button>
                </form>
            </div>

            {{-- Filters --}}
            <div class="log-filter-section">

                <div class="log-filter-heading">
                    <div>
                        <h6><i class="fas fa-sliders-h"></i> Filter Logs</h6>
                        <span>Choose a date range to find specific records.</span>
                    </div>

                    <button type="button" id="resetLogFilters" class="log-reset-btn">
                        <i class="fas fa-undo"></i> Reset Filters
                    </button>
                </div>

                <form id="logFilterForm" class="log-filter-form">

                    <div class="log-filter-group">
                        <label for="logRange">Date Range</label>

                        <select name="range" id="logRange" class="form-control">
                            <option value="today" selected>Today</option>
                            <option value="yesterday">Yesterday</option>
                            <option value="7days">Past 7 Days</option>
                            <option value="1month">Past 1 Month</option>
                            <option value="2months">Past 2 Months</option>
                            <option value="3months">Past 3 Months</option>
                            <option value="6months">Past 6 Months</option>
                            <option value="1year">Past 1 Year</option>
                            <option value="all">All Logs</option>
                            <option value="custom">Custom Date Range</option>
                        </select>
                    </div>

                    <div class="log-filter-group log-custom-date">
                        <label for="logStartDate">Start Date</label>
                        <input type="date" name="start_date" id="logStartDate" class="form-control" disabled>
                    </div>

                    <div class="log-filter-group log-custom-date">
                        <label for="logEndDate">End Date</label>
                        <input type="date" name="end_date" id="logEndDate" class="form-control" disabled>
                    </div>

                    <div class="log-filter-action">
                        <button type="submit" class="log-filter-btn">
                            <i class="fas fa-search"></i>
                            Apply Filters
                        </button>
                    </div>

                </form>
            </div>

            {{-- Table --}}
            <div class="log-table-section">

                <div class="log-table-heading">
                    <div>
                        <h6>Log Activity</h6>
                        <p>Detailed application event records.</p>
                    </div>

                    <span class="log-live-indicator">
                        <span></span> Log Records
                    </span>
                </div>

                <div class="table-responsive">
                    <table id="logTables" class="table log-data-table w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Timestamp</th>
                                <th>Level</th>
                                <th>Message</th>
                                <th>Details</th>
                            </tr>
                        </thead>
                    </table>
                </div>

            </div>

            <div class="log-card-footer">
                <div>
                    <i class="fas fa-info-circle"></i>
                    System logs are intended for administrative monitoring.
                </div>
                <span>Application Monitoring</span>
            </div>

        </div>

    </div>

    {{-- Centered Log Details Modal --}}
    <div class="modal fade log-details-modal" id="logDetailsModal" tabindex="-1" aria-labelledby="logDetailsModalLabel"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">

                <div class="log-modal-header">
                    <div class="log-modal-title">
                        <div class="log-modal-icon">
                            <i class="fas fa-file-code"></i>
                        </div>

                        <div>
                            <h5 id="logDetailsModalLabel">Log Details</h5>
                            <p>Complete application log information</p>
                        </div>
                    </div>

                    <button type="button" class="log-modal-close" data-dismiss="modal" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="modal-body log-modal-body">

                    <div class="log-modal-meta">
                        <div>
                            <span>Log Level</span>
                            <strong id="modalLogLevel">--</strong>
                        </div>

                        <div>
                            <span>Timestamp</span>
                            <strong id="modalLogTimestamp">--</strong>
                        </div>
                    </div>

                    <div class="log-detail-block">
                        <div class="log-detail-heading">
                            <span>Log Message</span>
                            <button type="button" class="log-copy-btn" data-copy-target="modalLogMessage">
                                <i class="far fa-copy"></i> Copy
                            </button>
                        </div>

                        <pre id="modalLogMessage">--</pre>
                    </div>

                    <div class="log-detail-block">
                        <div class="log-detail-heading">
                            <span>Exception / Context / Stack Trace</span>
                            <button type="button" class="log-copy-btn" data-copy-target="modalLogException">
                                <i class="far fa-copy"></i> Copy
                            </button>
                        </div>

                        <pre id="modalLogException">No additional details available.</pre>
                    </div>

                </div>

                <div class="log-modal-footer">
                    <span>
                        <i class="fas fa-shield-alt"></i>
                        Administrative Log Viewer
                    </span>

                    <button type="button" class="log-modal-done" data-dismiss="modal">
                        Close Details
                    </button>
                </div>

            </div>
        </div>
    </div>

@stop

@section('js')
    <script>
        window.logPageConfig = {
            url: "{{ route('settings.logs') }}",
            csrf: "{{ csrf_token() }}"
        };
    </script>

    <script src="{{ asset('js/backend/setting_management/setting_menu/log_page/log_modal.js') }}"></script>
    <script src="{{ asset('js/backend/setting_management/setting_menu/log_page/log_filters.js') }}"></script>
    <script src="{{ asset('js/backend/setting_management/setting_menu/log_page/log_table.js') }}"></script>
@stop
