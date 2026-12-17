document.addEventListener("DOMContentLoaded", function () {
    // Initialize Lucide icons.
    function refreshLucideIcons() {
        if (window.lucide) {
            window.lucide.createIcons();
        }
    }

    refreshLucideIcons();

    // Password Visibility Toggle.
    const passwordInput = document.getElementById("password");
    const passwordToggle = document.getElementById("togglePassword");

    if (passwordInput && passwordToggle) {
        passwordToggle.addEventListener("click", function () {
            const isPassword = passwordInput.type === "password";

            passwordInput.type = isPassword ? "text" : "password";

            passwordToggle.innerHTML = isPassword
                ? '<i data-lucide="eye-off"></i>'
                : '<i data-lucide="eye"></i>';

            passwordToggle.setAttribute(
                "aria-label",
                isPassword ? "Hide password" : "Show password",
            );

            refreshLucideIcons();
        });
    }

    // About Section Toggle.
    window.toggleAbout = function (showFull) {
        const shortContent = document.getElementById("aboutShort");
        const fullContent = document.getElementById("aboutFull");

        if (!shortContent || !fullContent) return;

        if (showFull) {
            shortContent.style.display = "none";
            fullContent.style.display = "block";
        } else {
            fullContent.style.display = "none";
            shortContent.style.display = "block";
        }

        refreshLucideIcons();
    };

    // System Problem Modal.
    const problemModal = document.getElementById("problemModal");

    const openProblemBtn = document.getElementById("openProblemBtn");
    const closeModalBtn = document.getElementById("closeModalBtn");

    function openProblemModal() {
        if (!problemModal) return;

        problemModal.classList.add("show");
        document.body.classList.add("modal-open");
    }

    function closeProblemModal() {
        if (!problemModal) return;

        problemModal.classList.remove("show");
        document.body.classList.remove("modal-open");
    }

    if (openProblemBtn) {
        openProblemBtn.addEventListener("click", openProblemModal);
    }

    if (closeModalBtn) {
        closeModalBtn.addEventListener("click", closeProblemModal);
    }

    if (problemModal) {
        problemModal.addEventListener("click", function (event) {
            if (event.target === problemModal) {
                closeProblemModal();
            }
        });
    }

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") {
            closeProblemModal();
        }
    });
});
