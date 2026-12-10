document.addEventListener("DOMContentLoaded", function () {
    const cards = document.querySelectorAll(".dashboard-stat-card");

    cards.forEach(function (card) {
        card.addEventListener("mouseenter", function () {
            card.classList.add("dashboard-card-active");
        });

        card.addEventListener("mouseleave", function () {
            card.classList.remove("dashboard-card-active");
        });
    });
});
