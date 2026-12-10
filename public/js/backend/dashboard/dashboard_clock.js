document.addEventListener("DOMContentLoaded", function () {
    const dateElement = document.getElementById("dashboardCurrentDate");
    const timeElement = document.getElementById("dashboardCurrentTime");

    if (!dateElement || !timeElement) return;

    function updateDashboardClock() {
        const now = new Date();

        dateElement.textContent = now.toLocaleDateString("en-GB", {
            weekday: "short",
            day: "2-digit",
            month: "short",
            year: "numeric",
        });

        timeElement.textContent = now.toLocaleTimeString("en-US", {
            hour: "2-digit",
            minute: "2-digit",
            second: "2-digit",
            hour12: true,
        });
    }

    updateDashboardClock();

    setInterval(updateDashboardClock, 1000);
});
