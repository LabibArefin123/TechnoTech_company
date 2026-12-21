(function () {
    "use strict";

    let pendingForm = null;
    let pendingUrl = null;
    let deleteModal = null;

    const defaultOptions = {
        title: "Are you sure?",
        message:
            "This record will be permanently deleted. This action cannot be undone.",
        buttonText: "Delete",
        cancelText: "Cancel",
    };

    function getModal() {
        const modalElement = document.getElementById("deleteConfirmModal");

        if (!modalElement || typeof bootstrap === "undefined") {
            console.error("Delete confirmation modal or Bootstrap is missing.");
            return null;
        }

        if (!deleteModal) {
            deleteModal = bootstrap.Modal.getOrCreateInstance(modalElement);
        }

        return modalElement;
    }

    function showDeleteModal(options = {}) {
        const modalElement = getModal();

        if (!modalElement) return;

        const config = {
            ...defaultOptions,
            ...options,
        };

        document.getElementById("deleteConfirmTitle").textContent =
            config.title;
        document.getElementById("deleteConfirmMessage").textContent =
            config.message;
        document.getElementById("deleteConfirmButtonText").textContent =
            config.buttonText;
        document.getElementById("deleteConfirmCancel").textContent =
            config.cancelText;

        deleteModal.show();
    }

    /**
     * Global delete confirmation function.
     *
     * Usage:
     * deleteConfirm({ form: this });
     * deleteConfirm({ formId: 'deleteForm1' });
     * deleteConfirm({ url: '/items/10' });
     */
    window.deleteConfirm = function (options = {}) {
        pendingForm = null;
        pendingUrl = null;

        // Allow deleteConfirm(this) when called from a form.
        if (options instanceof HTMLFormElement) {
            options = { form: options };
        }

        // Allow deleteConfirm('deleteFormId').
        if (typeof options === "string") {
            options = { formId: options };
        }

        if (options.form instanceof HTMLFormElement) {
            pendingForm = options.form;
        } else if (options.formId) {
            pendingForm = document.getElementById(options.formId);

            if (!(pendingForm instanceof HTMLFormElement)) {
                console.error("Delete form not found:", options.formId);
                return;
            }
        } else if (options.url) {
            pendingUrl = options.url;
        }

        if (!pendingForm && !pendingUrl) {
            console.error("deleteConfirm() requires a form, formId, or URL.");
            return;
        }

        showDeleteModal(options);
    };

    // Handle confirmation button.
    document.addEventListener("DOMContentLoaded", function () {
        const confirmButton = document.getElementById("deleteConfirmSubmit");

        if (!confirmButton) return;

        confirmButton.addEventListener("click", function () {
            if (pendingForm) {
                pendingForm.submit();
            } else if (pendingUrl) {
                window.location.href = pendingUrl;
            }
        });

        // Automatically intercept forms using js-delete-confirm.
        document.addEventListener("submit", function (event) {
            const form = event.target;

            if (!form.matches("form.js-delete-confirm")) return;

            event.preventDefault();

            window.deleteConfirm({
                form: form,
                title: form.dataset.confirmTitle,
                message: form.dataset.confirmMessage,
                buttonText: form.dataset.confirmButton || "Delete",
                cancelText: form.dataset.cancelButton || "Cancel",
            });
        });
    });
})();
