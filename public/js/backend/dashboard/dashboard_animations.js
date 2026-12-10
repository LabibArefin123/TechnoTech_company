document.addEventListener("DOMContentLoaded", function () {
    const counters = document.querySelectorAll(".dashboard-counter");

    counters.forEach(function (counter) {
        const target = Number(counter.dataset.count);

        if (!Number.isFinite(target) || target <= 0) return;

        const duration = 1000;
        const startTime = performance.now();

        function animateCounter(currentTime) {
            const progress = Math.min((currentTime - startTime) / duration, 1);

            const eased = 1 - Math.pow(1 - progress, 3);

            const currentValue = Math.floor(target * eased);

            counter.textContent = currentValue.toLocaleString();

            if (progress < 1) {
                requestAnimationFrame(animateCounter);
            } else {
                counter.textContent = target.toLocaleString();
            }
        }

        counter.textContent = "0";

        requestAnimationFrame(animateCounter);
    });
});
