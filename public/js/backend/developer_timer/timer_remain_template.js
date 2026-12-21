(function () {
    "use strict";

    window.DeveloperTimerTemplate = {
        getHTML() {
            return `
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
                        <span class="dev-timer-countdown-label">Time remaining</span>

                        <strong
                            class="dev-timer-countdown-value"
                            id="developerTimerCountdown">
                            Calculating...
                        </strong>

                        <span
                            class="dev-timer-countdown-message"
                            id="developerTimerMessage">
                            Your developer session is active.
                        </span>
                    </div>

                    <div class="dev-timer-progress-header">
                        <span>Session duration</span>
                        <span id="developerTimerPercentage">Remaining</span>
                    </div>

                    <div class="dev-timer-progress-track">
                        <div
                            class="dev-timer-progress-fill"
                            id="developerTimerProgress">
                        </div>
                    </div>

                    <div class="dev-timer-toast-footer">
                        <i class="fas fa-info-circle"></i>
                        This notification stays active until expiration.
                    </div>

                    <div class="dev-timer-actions">
                        <button
                            type="button"
                            class="dev-timer-disable-btn"
                            id="developerTimerDisable">
                            <i class="fas fa-power-off"></i>
                            <span>Turn Off Developer Mode</span>
                        </button>
                    </div>
                </div>
            `;
        },
    };
})();
