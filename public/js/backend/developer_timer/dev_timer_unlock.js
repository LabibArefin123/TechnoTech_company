(function () {
    "use strict";

    const form = document.getElementById("developerTimerUnlockForm");

    if (!form) return;

    const keyInput = document.getElementById("developerTimerUnlockKey");
    const errorElement = document.getElementById("developerTimerUnlockError");
    const submitButton = form.querySelector("button[type='submit']");
    const toggleButton = document.getElementById("toggleDeveloperTimerKey");

    toggleButton?.addEventListener("click", function () {
        const isPassword = keyInput.type === "password";

        keyInput.type = isPassword ? "text" : "password";

        this.innerHTML = isPassword
            ? '<i class="fas fa-eye-slash"></i>'
            : '<i class="fas fa-eye"></i>';
    });

    form.addEventListener("submit", async function (event) {
        event.preventDefault();

        const unlockKey = keyInput.value.trim();

        if (!unlockKey) return;

        errorElement.textContent = "";
        submitButton.disabled = true;
        submitButton.innerHTML =
            '<i class="fas fa-spinner fa-spin"></i> Verifying...';

        try {
            const response = await fetch(window.developerTimerUnlockUrl, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    Accept: "application/json",
                    "X-CSRF-TOKEN": document.querySelector(
                        'meta[name="csrf-token"]',
                    ).content,
                },
                body: JSON.stringify({
                    unlock_key: unlockKey,
                }),
            });

            const data = await response.json();

            if (!response.ok || data.status !== "success") {
                throw new Error(
                    data.message || "Invalid developer access key.",
                );
            }

            // Reload to render the protected settings panel.
            window.location.reload();
        } catch (error) {
            errorElement.textContent = error.message;

            keyInput.value = "";
            keyInput.focus();

            submitButton.disabled = false;
            submitButton.innerHTML =
                '<i class="fas fa-unlock-alt"></i> Verify & Unlock Settings';
        }
    });
})();
