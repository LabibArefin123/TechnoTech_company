/* ==========================================
   Activity Logs - DataTable
========================================== */

$(document).ready(function () {
    "use strict";

    const config = window.activityLogConfig;

    if (!config || !config.url || !$("#dataTables").length) {
        console.error("[Activity Logs] Table configuration missing.");
        return;
    }

    // Prevent duplicate initialization.
    if ($.fn.DataTable.isDataTable("#dataTables")) {
        return;
    }

    window.activityLogTable = $("#dataTables").DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        autoWidth: false,

        pageLength: 25,

        lengthMenu: [
            [10, 25, 50, 100],
            [10, 25, 50, 100],
        ],

        // Controller already orders by latest created_at.
        order: [[7, "desc"]],

        ajax: {
            url: config.url,
            type: "GET",

            data: function (d) {
                d.user = $("#user").val();

                d.log_name = $("#log_name").val().trim();

                d.model = $("#model").val().trim();

                d.from_date = $("#from_date").val();

                d.to_date = $("#to_date").val();

                d.source = $("#source").val() || "real";

                d.description = $("#description").val().trim();
            },

            error: function (xhr) {
                console.error("[Activity Logs] AJAX Error:", xhr.responseText);

                if (typeof toastr !== "undefined") {
                    toastr.error(
                        xhr.responseJSON?.message ||
                            "Unable to load activity logs.",
                    );
                }
            },
        },

        columns: [
            {
                data: "DT_RowIndex",
                orderable: false,
                searchable: false,
                width: "45px",
            },

            {
                data: "user",
                orderable: false,
                searchable: false,
            },

            {
                data: "log",
                orderable: false,
                searchable: false,
            },

            {
                data: "description",
                name: "description",
                orderable: true,
                searchable: true,
            },

            {
                data: "model",
                orderable: false,
                searchable: false,
            },

            {
                data: "subject_id",
                name: "subject_id",
                orderable: true,
                searchable: true,
            },

            {
                data: "details",
                orderable: false,
                searchable: false,
            },

            {
                data: "date",
                name: "created_at",
                orderable: true,
                searchable: false,
            },
        ],

        language: {
            processing:
                '<i class="fas fa-spinner fa-spin mr-2"></i> Loading activity logs...',

            emptyTable: "No activity logs available.",

            zeroRecords: "No matching activity logs found.",

            lengthMenu: "Show _MENU_ logs",

            info: "Showing _START_ to _END_ of _TOTAL_ logs",

            infoEmpty: "No activity logs found.",

            infoFiltered: "(filtered from _MAX_ total logs)",

            paginate: {
                previous: '<i class="fas fa-chevron-left"></i>',

                next: '<i class="fas fa-chevron-right"></i>',
            },
        },

        drawCallback: function () {
            console.log("[Activity Logs] Table refreshed.");
        },
    });

    console.log("[Activity Logs] DataTable initialized successfully.");
});
