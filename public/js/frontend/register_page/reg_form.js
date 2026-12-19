document.addEventListener("DOMContentLoaded", function () {
    /* =====================================
       PASSWORD VISIBILITY
    ===================================== */

    document
        .querySelectorAll("[data-password-target]")
        .forEach(function (button) {
            button.addEventListener("click", function () {
                const targetId = button.dataset.passwordTarget;
                const input = document.getElementById(targetId);

                if (!input) return;

                const showPassword = input.type === "password";

                input.type = showPassword ? "text" : "password";

                button.setAttribute(
                    "aria-label",
                    showPassword ? "Hide password" : "Show password",
                );

                button.innerHTML = showPassword
                    ? '<i data-lucide="eye-off"></i>'
                    : '<i data-lucide="eye"></i>';

                if (window.lucide) {
                    window.lucide.createIcons();
                }
            });
        });

    /* =====================================
       REGISTRATION SUBMIT
    ===================================== */

    const form = document.getElementById("registerForm");
    const submitButton = document.getElementById("registerSubmit");

    if (form && submitButton) {
        form.addEventListener("submit", function () {
            if (!form.checkValidity()) return;

            submitButton.disabled = true;

            const buttonText = submitButton.querySelector("span");

            if (buttonText) {
                buttonText.textContent = "Creating Account...";
            }
        });
    }

    /* =====================================
       INITIAL ICONS
    ===================================== */

    if (window.lucide) {
        window.lucide.createIcons();
    }
});
