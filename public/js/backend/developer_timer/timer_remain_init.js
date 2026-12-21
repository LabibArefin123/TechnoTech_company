/* =========================================================
   DEVELOPER MODE - TIMER INITIALIZATION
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

        if (window.developerTimerToastInitialized) {
            return;
        }

        window.developerTimerToastInitialized = true;

        const totalDuration =
            startedAt && expiresAt > startedAt ? expiresAt - startedAt : null;

        window.DeveloperTimerCountdown.start({
            expiresAt,
            totalDuration,
        });
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initializeDeveloperTimer);
    } else {
        initializeDeveloperTimer();
    }
})();
