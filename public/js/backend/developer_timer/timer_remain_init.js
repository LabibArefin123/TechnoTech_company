document.addEventListener("DOMContentLoaded", function () {
    "use strict";

    const timerData = document.getElementById("developerTimerData");

    if (
        !timerData ||
        typeof Swal === "undefined" ||
        !window.DeveloperTimerTemplate ||
        !window.DeveloperTimerCountdown ||
        !window.DeveloperTimerFormat
    ) {
        return;
    }

    const expiresAt = Number(timerData.dataset.expiresAt);
    const startedAt = Number(timerData.dataset.startedAt);
    const disableUrl = timerData.dataset.disableUrl;

    if (!expiresAt || !disableUrl) {
        console.error("Developer timer: Invalid timer configuration.");
        return;
    }

    const totalDuration = startedAt > 0 ? expiresAt - startedAt : 0;

    let timerToastOpen = false;
    let timerDisabled = false;
    let reopenButton = null;

    function removeReopenButton() {
        if (reopenButton) {
            reopenButton.remove();
            reopenButton = null;
        }
    }

    function createReopenButton() {
        if (reopenButton || timerToastOpen || timerDisabled) {
            return;
        }

        reopenButton = document.createElement("button");
        reopenButton.type = "button";
        reopenButton.className = "dev-timer-reopen";
        reopenButton.setAttribute("aria-label", "Open developer timer");

        reopenButton.innerHTML = `
            <i class="fas fa-clock"></i>
            <span>Session Timer</span>
            <i class="fas fa-chevron-left dev-timer-reopen-arrow"></i>
        `;

        reopenButton.addEventListener("click", openTimerToast);

        document.body.appendChild(reopenButton);
    }

    async function disableDeveloperMode(button) {
        if (timerDisabled || button.disabled) {
            return;
        }

        const originalHTML = button.innerHTML;

        button.disabled = true;
        button.innerHTML = `
            <i class="fas fa-spinner fa-spin"></i>
            <span>Turning Off...</span>
        `;

        try {
            const response = await fetch(disableUrl, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    Accept: "application/json",
                    "X-CSRF-TOKEN":
                        document
                            .querySelector('meta[name="csrf-token"]')
                            ?.getAttribute("content") || "",
                },
                body: JSON.stringify({}),
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(
                    result.message || "Unable to turn off Developer Mode.",
                );
            }

            timerDisabled = true;

            // Stop all countdown activity.
            window.DeveloperTimerCountdown.stop();

            // Remove the reopen button if it exists.
            removeReopenButton();

            // Remove timer data from the current page.
            timerData.remove();

            // Close the timer modal.
            Swal.close();
        } catch (error) {
            console.error("Developer timer shutdown failed:", error);

            button.disabled = false;
            button.innerHTML = originalHTML;

            const message = document.createElement("div");
            message.className = "dev-timer-error-message";
            message.textContent =
                error.message || "Something went wrong. Please try again.";

            const existingMessage = document.querySelector(
                ".dev-timer-error-message",
            );

            if (existingMessage) {
                existingMessage.remove();
            }

            button.parentElement.appendChild(message);
        }
    }

    function openTimerToast() {
        if (timerToastOpen || timerDisabled) {
            return;
        }

        const templateHTML = window.DeveloperTimerTemplate.getHTML();

        if (!templateHTML) {
            console.error("Developer timer template is empty.");
            return;
        }

        timerToastOpen = true;
        removeReopenButton();

        Swal.fire({
            toast: true,
            position: "top-end",
            width: 365,
            html: templateHTML,
            showConfirmButton: false,
            showCloseButton: true,
            allowOutsideClick: false,
            allowEscapeKey: false,
            backdrop: false,

            customClass: {
                popup: "dev-timer-toast",
            },

            showClass: {
                popup: "dev-timer-slide-in",
            },

            hideClass: {
                popup: "dev-timer-slide-out",
            },

            didOpen: function (popup) {
                window.DeveloperTimerCountdown.start({
                    expiresAt: expiresAt,
                    totalDuration: totalDuration,
                    popup: popup,
                });

                const disableButton = popup.querySelector(
                    "#developerTimerDisable",
                );

                if (disableButton) {
                    disableButton.addEventListener("click", function () {
                        disableDeveloperMode(disableButton);
                    });
                }
            },

            willClose: function () {
                window.DeveloperTimerCountdown.stop();
            },

            didClose: function () {
                timerToastOpen = false;

                if (!timerDisabled) {
                    createReopenButton();
                }
            },
        });
    }

    openTimerToast();
});
