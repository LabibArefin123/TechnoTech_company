/* =========================================================
   DEVELOPER MODE - REMAINING TIMER
========================================================= */

(function () {
    "use strict";

    function initializeDeveloperTimer() {
        const timerData = document.getElementById("developerTimerData");

        if (!timerData || typeof Swal === "undefined") {
            return;
        }

        const expiresAt = Number(timerData.dataset.expiresAt);
        const startedAt = Number(timerData.dataset.startedAt);

        if (!expiresAt || expiresAt <= Date.now()) {
            return;
        }

        // Avoid opening duplicate notifications.
        if (window.developerTimerToastInitialized) {
            return;
        }

        window.developerTimerToastInitialized = true;

        const totalDuration =
            startedAt && expiresAt > startedAt ? expiresAt - startedAt : null;

        let countdownInterval = null;
        let expirationHandled = false;

        const formatRemainingTime = (milliseconds) => {
            const totalSeconds = Math.max(0, Math.floor(milliseconds / 1000));

            const hours = Math.floor(totalSeconds / 3600);
            const minutes = Math.floor((totalSeconds % 3600) / 60);
            const seconds = totalSeconds % 60;

            if (hours > 0) {
                return `${hours} hr ${minutes} mins`;
            }

            if (minutes > 0) {
                return `${minutes} mins ${seconds} secs`;
            }

            return `${seconds} secs`;
        };

        const html = `
            <div class="dev-timer-toast-content">

                <div class="dev-timer-toast-header">

                    <div class="dev-timer-toast-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>

                    <div class="dev-timer-toast-heading">
                        <h6>Developer Mode Active</h6>
                        <span>Your temporary access is running</span>
                    </div>

                    <div class="dev-timer-status">
                        <span class="dev-timer-status-dot"></span>
                        ACTIVE
                    </div>

                </div>

                <div class="dev-timer-countdown">

                    <span class="dev-timer-countdown-label">
                        Time remaining
                    </span>

                    <strong
                        class="dev-timer-countdown-value"
                        id="developerTimerCountdown"
                    >
                        Calculating...
                    </strong>

                    <span
                        class="dev-timer-countdown-message"
                        id="developerTimerMessage"
                    >
                        Your developer session is active.
                    </span>

                </div>

                <div class="dev-timer-progress-header">
                    <span>Session duration</span>

                    <span id="developerTimerPercentage">
                        Remaining
                    </span>
                </div>

                <div class="dev-timer-progress-track">
                    <div
                        class="dev-timer-progress-fill"
                        id="developerTimerProgress"
                    ></div>
                </div>

                <div class="dev-timer-toast-footer">
                    <i class="fas fa-info-circle"></i>
                    This notification stays active until expiration.
                </div>

            </div>
        `;

        Swal.fire({
            toast: true,
            position: "top-start",
            html: html,
            width: 365,
            padding: 0,
            background: "#ffffff",
            showConfirmButton: false,
            showCloseButton: true,
            allowOutsideClick: false,
            allowEscapeKey: false,
            timer: undefined,
            customClass: {
                popup: "dev-timer-toast",
            },
            didOpen: (popup) => {
                const countdown = popup.querySelector(
                    "#developerTimerCountdown",
                );

                const message = popup.querySelector("#developerTimerMessage");

                const progress = popup.querySelector("#developerTimerProgress");

                const percentage = popup.querySelector(
                    "#developerTimerPercentage",
                );

                const updateCountdown = () => {
                    const remaining = expiresAt - Date.now();

                    if (remaining <= 0) {
                        if (expirationHandled) {
                            return;
                        }

                        expirationHandled = true;

                        clearInterval(countdownInterval);

                        countdown.textContent = "00:00";
                        message.textContent = "Developer access has expired.";
                        percentage.textContent = "Expired";

                        progress.style.width = "0%";

                        setTimeout(() => {
                            Swal.close();
                            window.location.reload();
                        }, 1200);

                        return;
                    }

                    countdown.textContent = formatRemainingTime(remaining);

                    message.textContent = `You have ${formatRemainingTime(remaining)} remaining.`;

                    if (totalDuration) {
                        const remainingPercentage = Math.max(
                            0,
                            Math.min(100, (remaining / totalDuration) * 100),
                        );

                        progress.style.width = `${remainingPercentage}%`;

                        percentage.textContent = `${Math.ceil(remainingPercentage)}% remaining`;
                    } else {
                        progress.style.width = "100%";
                        percentage.textContent = "Active";
                    }
                };

                updateCountdown();

                countdownInterval = setInterval(updateCountdown, 1000);
            },
            willClose: () => {
                clearInterval(countdownInterval);
            },
        });
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initializeDeveloperTimer);
    } else {
        initializeDeveloperTimer();
    }
})();
