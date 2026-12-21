/* =========================================================
   DEVELOPER MODE - COUNTDOWN CONTROLLER
========================================================= */

(function () {
    "use strict";

    let countdownInterval = null;
    let expirationTimeout = null;
    let expirationHandled = false;

    window.DeveloperTimerCountdown = {
        start({ expiresAt, totalDuration, popup } = {}) {
            // Prevent duplicate countdown intervals.
            this.stop();

            if (!expiresAt || !popup) {
                console.error(
                    "Developer timer: Missing expiry timestamp or popup.",
                );
                return;
            }

            expirationHandled = false;

            const countdown = popup.querySelector("#developerTimerCountdown");

            const message = popup.querySelector("#developerTimerMessage");

            const progress = popup.querySelector("#developerTimerProgress");

            const percentage = popup.querySelector("#developerTimerPercentage");

            if (!countdown || !message || !progress || !percentage) {
                console.error("Developer timer: Countdown elements not found.");
                return;
            }

            const updateCountdown = () => {
                const remaining = expiresAt - Date.now();

                if (remaining <= 0) {
                    if (expirationHandled) return;

                    expirationHandled = true;

                    this.stop();

                    countdown.textContent = "00:00";
                    message.textContent = "Developer access has expired.";
                    percentage.textContent = "Expired";
                    progress.style.width = "0%";

                    expirationTimeout = setTimeout(() => {
                        Swal.close();
                        window.location.reload();
                    }, 1200);

                    return;
                }

                const formattedTime =
                    window.DeveloperTimerFormat.formatRemainingTime(remaining);

                countdown.textContent = formattedTime;

                message.textContent = `You have ${formattedTime} remaining.`;

                if (totalDuration > 0) {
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

            // Immediately display the correct remaining time.
            updateCountdown();

            if (!expirationHandled) {
                countdownInterval = setInterval(updateCountdown, 1000);
            }
        },

        stop() {
            if (countdownInterval) {
                clearInterval(countdownInterval);
                countdownInterval = null;
            }

            if (expirationTimeout) {
                clearTimeout(expirationTimeout);
                expirationTimeout = null;
            }
        },
    };
})();
