
document.addEventListener("DOMContentLoaded", function () {
    const profileImage = document.getElementById("profileImage");

    if (profileImage) {
        profileImage.addEventListener("error", function () {
            if (this.dataset.fallbackApplied) return;

            this.dataset.fallbackApplied = "true";
            this.src = "/uploads/images/default.jpg";
        });
    }

    document.body.classList.add("profile-page-loaded");
});
