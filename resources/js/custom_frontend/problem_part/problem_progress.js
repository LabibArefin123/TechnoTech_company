export function initializeProblemProgress(modal) {
    const circle = modal.querySelector(".progress-ring .progress");

    const progressText = document.getElementById("progressText");
    const progressPercentage = document.getElementById("progressPercentage");
    const progressBar = document.getElementById("progressBar");
    const progressMessage = document.getElementById("progressMessage");

    const circumference = 2 * Math.PI * 50;

    if (circle) {
        circle.style.strokeDasharray = circumference;
        circle.style.strokeDashoffset = circumference;
    }

    function updateProgress(value, message) {
        const percent = Math.max(0, Math.min(100, value));

        const offset = circumference - (circumference * percent) / 100;

        if (circle) {
            circle.style.strokeDashoffset = offset;
        }

        if (progressText) {
            progressText.textContent = Math.round(percent) + "%";
        }

        if (progressPercentage) {
            progressPercentage.textContent = Math.round(percent) + "%";
        }

        if (progressBar) {
            progressBar.style.width = percent + "%";
        }

        if (message && progressMessage) {
            progressMessage.textContent = message;
        }
    }

    return {
        updateProgress,
    };
}
