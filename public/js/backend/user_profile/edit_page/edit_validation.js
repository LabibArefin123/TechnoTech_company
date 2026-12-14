document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("profileUpdateForm");
    const saveButton = document.getElementById("saveProfileBtn");
    const closeAlert = document.getElementById("closeValidationAlert");
    const validationAlert = document.getElementById("validationAlert");

    // Close validation alert
    if (closeAlert && validationAlert) {
        closeAlert.addEventListener("click", function () {
            validationAlert.style.display = "none";
        });
    }

    if (!form) return;

    let submitting = false;

    form.addEventListener("submit", function (event) {
        // Prevent duplicate submission
        if (submitting) {
            event.preventDefault();
            return;
        }

        // Validate password confirmation
        if (
            typeof window.validateProfilePassword === "function" &&
            !window.validateProfilePassword()
        ) {
            event.preventDefault();

            document.getElementById("confirm_password")?.focus();

            return;
        }

        // Native form validation
        if (!form.checkValidity()) {
            event.preventDefault();
            form.reportValidity();

            return;
        }

        // Allow Laravel submission
        submitting = true;

        if (saveButton) {
            saveButton.disabled = true;

            saveButton.innerHTML = `
                <i class="fas fa-spinner fa-spin"></i>
                <span>Updating Profile...</span>
            `;
        }
    });
});
