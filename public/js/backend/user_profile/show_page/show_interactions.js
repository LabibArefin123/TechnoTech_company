document.addEventListener("DOMContentLoaded", function () {
    const editButtons = document.querySelectorAll(
        "#editProfileBtn, .completion-edit-btn, .information-card-footer a",
    );

    editButtons.forEach((button) => {
        button.addEventListener("click", function () {
            this.classList.add("profile-editing");

            const icon = this.querySelector("i");

            if (icon) {
                icon.classList.add("fa-spin");
            }
        });
    });

    const overviewCards = document.querySelectorAll(".profile-overview-card");

    overviewCards.forEach((card) => {
        card.addEventListener("mouseenter", function () {
            this.classList.add("overview-active");
        });

        card.addEventListener("mouseleave", function () {
            this.classList.remove("overview-active");
        });
    });
});
