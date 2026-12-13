/* =========================================
   PROJECT DELETE CONFIRMATION
========================================= */

document.addEventListener("DOMContentLoaded", function () {
    document.addEventListener("click", function (event) {
        const button = event.target.closest(".delete-confirm");

        if (!button) return;

        event.preventDefault();

        const form = button.closest(".project-delete-form");

        if (!form) return;

        Swal.fire({
            title: "Delete Project?",
            text: "This project will be permanently deleted. This action cannot be undone.",
            icon: "warning",

            showCancelButton: true,

            confirmButtonText: "Yes, Delete",
            cancelButtonText: "Cancel",

            confirmButtonColor: "#dc3545",
            cancelButtonColor: "#6c757d",

            reverseButtons: true,
            focusCancel: true,

            customClass: {
                popup: "project-delete-popup",
                confirmButton: "project-delete-confirm-btn",
                cancelButton: "project-delete-cancel-btn",
            },
        }).then(function (result) {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
