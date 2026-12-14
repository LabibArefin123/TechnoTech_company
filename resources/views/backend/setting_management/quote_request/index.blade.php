
@extends('adminlte::page')

@section('title', 'Quote Requests')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/quote_request/index_page/index_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/quote_request/index_page/index_actions.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/quote_request/index_page/index_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/quote_request/index_page/index_datatable.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/quote_request/index_page/index_resp.css') }}">
@stop

@section('content')
    <div class="quote-page">

        <div class="quote-page-header">
            <div class="quote-header-content">
                <div class="quote-header-icon">
                    <i class="fas fa-file-invoice"></i>
                </div>
                <div>
                    <span class="quote-eyebrow">CUSTOMER MANAGEMENT</span>
                    <h1>Quote Requests</h1>
                    <p>Review and manage project inquiries submitted by customers.</p>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="quote-alert quote-alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        <div class="quote-table-card">
            <div class="quote-table-heading">
                <div>
                    <h3><i class="fas fa-inbox"></i> Customer Inquiries</h3>
                    <p>All submitted quote requests are listed below.</p>
                </div>
                <span class="quote-table-label">
                    <i class="fas fa-database"></i> Request Records
                </span>
            </div>

            <div class="quote-table-body">
                <table class="table w-100" id="quoteTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Customer</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Project Type</th>
                            <th>Message</th>
                            <th>Requested At</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
@stop

@section('js')
    <script>
        $(function () {
            $.fn.dataTable.ext.errMode = 'none';

            const table = $('#quoteTable').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                autoWidth: false,
                deferRender: true,
                searchDelay: 400,
                pageLength: 10,
                order: [[6, 'desc']],
                ajax: {
                    url: @json(route('quote_requests.index')),
                    type: 'GET',
                    dataType: 'json',
                    timeout: 30000,
                    error: function (xhr, status) {
                        console.error('Quote Request DataTable error:', {
                            status: xhr.status,
                            response: xhr.responseText
                        });

                        let message = 'Unable to load quote requests.';
                        if (status === 'timeout') {
                            message = 'The request timed out. Please try again.';
                        } else if (xhr.status === 401) {
                            message = 'Your session has expired. Please log in again.';
                        } else if (xhr.status === 403) {
                            message = 'You do not have permission to view quote requests.';
                        } else if (xhr.status >= 500) {
                            message = 'A server error occurred. Please check the application logs.';
                        }

                        $('#quoteTableError').remove();
                        $('<div id="quoteTableError" class="quote-alert quote-alert-error"></div>')
                            .text(message)
                            .insertBefore('#quoteTable');
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'name', name: 'name' },
                    { data: 'phone', name: 'phone' },
                    { data: 'email', name: 'email' },
                    { data: 'project_type', name: 'project_type' },
                    { data: 'message', name: 'message', orderable: false, searchable: false },
                    { data: 'created_at', name: 'created_at' },
                    { data: 'action', orderable: false, searchable: false }
                ],
                language: {
                    processing: '<span class="quote-loading"><i class="fas fa-spinner fa-spin"></i> Loading requests...</span>',
                    emptyTable: 'No quote requests have been submitted yet.',
                    zeroRecords: 'No matching quote requests found.',
                    search: '',
                    searchPlaceholder: 'Search quote requests...',
                    lengthMenu: 'Show _MENU_ records',
                    info: 'Showing _START_ to _END_ of _TOTAL_ requests',
                    infoEmpty: 'No requests available',
                    paginate: {
                        previous: '<i class="fas fa-chevron-left"></i>',
                        next: '<i class="fas fa-chevron-right"></i>'
                    }
                },
                drawCallback: function () {
                    $('#quoteTableError').remove();
                },
                initComplete: function () {
                    const wrapper = $('#quoteTable_wrapper');
                    wrapper.find('.dataTables_filter input').addClass('form-control form-control-sm');
                    wrapper.find('.dataTables_length select').addClass('form-control form-control-sm');
                }
            });

            table.on('error.dt', function (e, settings, techNote, message) {
                console.error('Quote DataTables warning:', message);
            });
        });
    </script>
@stop
