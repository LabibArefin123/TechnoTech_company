document.addEventListener("DOMContentLoaded", function () {
    const toggleButtons = document.querySelectorAll(".password-toggle-btn");

    const newPassword = document.getElementById("new_password");
    const confirmPassword = document.getElementById("confirm_password");
    const matchMessage = document.getElementById("passwordMatchMessage");

    // Show / Hide Password
    toggleButtons.forEach((button) => {
        button.addEventListener("click", function () {
            const targetId = this.dataset.target;
            const input = document.getElementById(targetId);

            if (!input) return;

            const icon = this.querySelector("i");

            const isPassword = input.type === "password";

            input.type = isPassword ? "text" : "password";

            if (icon) {
                icon.classList.toggle("fa-eye", !isPassword);
                icon.classList.toggle("fa-eye-slash", isPassword);
            }

            this.setAttribute(
                "aria-label",
                isPassword ? "Hide password" : "Show password",
            );
        });
    });

    // Password Match Validation
    function checkPasswordMatch() {
        if (!newPassword || !confirmPassword || !matchMessage) return true;

        const newValue = newPassword.value;
        const confirmValue = confirmPassword.value;

        matchMessage.textContent = "";
        matchMessage.className = "password-match-message";

        if (!newValue && !confirmValue) {
            return true;
        }

        if (!confirmValue) {
            matchMessage.textContent = "Please confirm your new password.";
            matchMessage.classList.add("match-error");

            return false;
        }

        if (newValue !== confirmValue) {
            matchMessage.textContent = "Passwords do not match.";
            matchMessage.classList.add("match-error");

            return false;
        }

        matchMessage.textContent = "Passwords match successfully.";
        matchMessage.classList.add("match-success");

        return true;
    }

    if (newPassword && confirmPassword) {
        newPassword.addEventListener("input", checkPasswordMatch);

        confirmPassword.addEventListener("input", checkPasswordMatch);
    }

    window.validateProfilePassword = checkPasswordMatch;
});
