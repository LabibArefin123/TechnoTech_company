document.addEventListener("DOMContentLoaded", function () {
    const circle = document.getElementById("profileCompletionCircle");
    const progressBar = document.getElementById("profileProgressBar");

    if (!circle || !progressBar) return;

    const progress = Math.min(
        100,
        Math.max(0, Number(circle.dataset.progress) || 0),
    );

    const prefersReducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)",
    ).matches;

    const degrees = (progress / 100) * 360;

    if (prefersReducedMotion) {
        circle.style.background = `conic-gradient(#198754 ${degrees}deg, #e9eff0 ${degrees}deg)`;

        progressBar.style.width = `${progress}%`;
        return;
    }

    requestAnimationFrame(() => {
        circle.style.background = `conic-gradient(#198754 ${degrees}deg, #e9eff0 ${degrees}deg)`;

        progressBar.style.width = `${progress}%`;
    });
});
