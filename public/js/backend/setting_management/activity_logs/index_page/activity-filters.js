/* ==========================================
   Activity Logs - Filters
========================================== */

$(document).ready(function () {
    "use strict";

    const filterForm = $("#activityFilterForm");

    const filterButton = $("#filterBtn");

    const resetButton = $("#resetFilterBtn");

    // ==========================================
    // Notification
    // ==========================================

    function notify(type, message) {
        if (typeof toastr !== "undefined") {
            toastr[type](message);
        } else {
            alert(message);
        }
    }

    // ==========================================
    // Reload DataTable
    // ==========================================

    function reloadActivityTable() {
        if (!window.activityLogTable) {
            console.error("[Activity Logs] DataTable is not initialized.");

            return;
        }

        window.activityLogTable.ajax.reload();
    }

    // ==========================================
    // Validate Date Range
    // ==========================================

    function validateDates() {
        const fromDate = $("#from_date").val();

        const toDate = $("#to_date").val();

        if (fromDate && toDate && fromDate > toDate) {
            notify("warning", "From Date cannot be later than To Date.");

            return false;
        }

        return true;
    }

    // ==========================================
    // Apply Filters
    // ==========================================

    filterForm.on("submit", function (e) {
        e.preventDefault();

        if (!validateDates()) {
            return;
        }

        filterButton
            .prop("disabled", true)
            .html('<i class="fas fa-spinner fa-spin mr-1"></i> Filtering...');

        reloadActivityTable();
    });

    // ==========================================
    // Restore Button After AJAX
    // ==========================================

    $("#dataTables").on("xhr.dt", function () {
        filterButton
            .prop("disabled", false)
            .html('<i class="fas fa-search mr-1"></i> Apply Filters');
    });

    // ==========================================
    // Reset Filters
    // ==========================================

    resetButton.on("click", function () {
        filterForm[0].reset();

        // Controller default source.
        $("#source").val("real");

        $("#from_date").removeAttr("max");

        $("#to_date").removeAttr("min");

        filterButton
            .prop("disabled", false)
            .html('<i class="fas fa-search mr-1"></i> Apply Filters');

        reloadActivityTable();
    });

    // ==========================================
    // Date Range Restrictions
    // ==========================================

    $("#from_date").on("change", function () {
        const fromDate = $(this).val();

        $("#to_date").attr("min", fromDate || "");
    });

    $("#to_date").on("change", function () {
        const toDate = $(this).val();

        $("#from_date").attr("max", toDate || "");
    });

    // ==========================================
    // Enter Key Support
    // ==========================================

    filterForm.find("input").on("keydown", function (e) {
        if (e.key === "Enter") {
            e.preventDefault();

            filterForm.trigger("submit");
        }
    });

    // ==========================================
    // Initial Source
    // ==========================================

    if (!$("#source").val()) {
        $("#source").val("real");
    }

    console.log("[Activity Logs] Filters initialized successfully.");
});
