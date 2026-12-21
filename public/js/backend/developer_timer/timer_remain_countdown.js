/* =========================================================
   DEVELOPER MODE - COUNTDOWN CONTROLLER
========================================================= */

(function () {
    "use strict";

    window.DeveloperTimerCountdown = {
        start({ expiresAt, totalDuration }) {
            let countdownInterval = null;
            let expirationHandled = false;

            Swal.fire({
                toast: true,
                position: "top-start",
                html: window.DeveloperTimerTemplate.getHTML(),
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

                    const message = popup.querySelector(
                        "#developerTimerMessage",
                    );

                    const progress = popup.querySelector(
                        "#developerTimerProgress",
                    );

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

                            message.textContent =
                                "Developer access has expired.";

                            percentage.textContent = "Expired";

                            progress.style.width = "0%";

                            setTimeout(() => {
                                Swal.close();
                                window.location.reload();
                            }, 1200);

                            return;
                        }

                        const formattedTime =
                            window.DeveloperTimerFormat.formatRemainingTime(
                                remaining,
                            );

                        countdown.textContent = formattedTime;

                        message.textContent = `You have ${formattedTime} remaining.`;

                        if (totalDuration) {
                            const remainingPercentage = Math.max(
                                0,
                                Math.min(
                                    100,
                                    (remaining / totalDuration) * 100,
                                ),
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
        },
    };
})();
