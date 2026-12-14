/**
 * Permission Bulk Delete
 * Handles AJAX-based permission deletion.
 */

$(document).ready(function () {
    "use strict";

    // ==========================================
    // Notification Handler
    // ==========================================

    function showNotification(type, message) {
        if (typeof toastr !== "undefined") {
            toastr[type](message);
        } else {
            alert(message);
        }
    }

    // ==========================================
    // Bulk Delete Permissions
    // ==========================================

    $("#delete-selected").on("click", function (e) {
        e.preventDefault();

        const deleteButton = $(this);

        // Collect Selected IDs
        const ids = $("#dataTables .row-checkbox:checked")
            .map(function () {
                return $(this).val();
            })
            .get();

        // ==========================================
        // Validate Selection
        // ==========================================

        if (ids.length === 0) {
            showNotification(
                "warning",
                "Please select at least one permission to delete.",
            );

            return;
        }

        // ==========================================
        // Confirmation
        // ==========================================

        if (!confirm("Are you sure you want to delete selected permissions?")) {
            return;
        }

        // ==========================================
        // Button Loading State
        // ==========================================

        const originalHtml = deleteButton.html();

        deleteButton
            .prop("disabled", true)
            .html('<i class="fas fa-spinner fa-spin"></i> Deleting...');

        // ==========================================
        // AJAX Request
        // ==========================================

        $.ajax({
            url: window.permissionBulkDeleteUrl,

            method: "POST",

            data: {
                _token: window.permissionCsrfToken,

                ids: ids,
            },

            success: function (response) {
                showNotification(
                    "success",
                    response.message ||
                        "Selected permissions deleted successfully.",
                );

                setTimeout(function () {
                    location.reload();
                }, 700);
            },

            error: function (xhr) {
                const message =
                    xhr.responseJSON?.message ||
                    "Something went wrong while deleting permissions.";

                showNotification("error", message);

                deleteButton.prop("disabled", false).html(originalHtml);
            },
        });
    });

    console.log("[Permission Management] Bulk delete initialized.");
});
