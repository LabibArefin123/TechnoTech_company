document.addEventListener("DOMContentLoaded", function () {
    const percentInput = document.getElementById("percent");
    const percentValue = document.getElementById("skillPercentValue");
    const percentBar = document.getElementById("skillPercentBar");

    const imageInput = document.getElementById("image");
    const imagePreview = document.getElementById("skillImagePreview");
    const previewImage = document.getElementById("skillPreviewImage");

    // Live proficiency preview
    if (percentInput && percentValue && percentBar) {
        function updatePercentage() {
            let value = Number(percentInput.value);

            if (!Number.isFinite(value)) {
                value = 0;
            }

            value = Math.max(0, Math.min(100, value));

            percentValue.textContent = value + "%";
            percentBar.style.width = value + "%";
        }

        percentInput.addEventListener("input", updatePercentage);
        updatePercentage();
    }

    // Image preview
    if (imageInput && imagePreview && previewImage) {
        imageInput.addEventListener("change", function () {
            const file = this.files && this.files[0];

            if (!file) {
                imagePreview.style.display = "none";
                previewImage.removeAttribute("src");
                return;
            }

            const allowedTypes = ["image/jpeg", "image/png", "image/webp"];

            if (!allowedTypes.includes(file.type)) {
                this.value = "";
                imagePreview.style.display = "none";

                if (typeof window.backendNotification === "function") {
                    window.backendNotification(
                        "error",
                        "Please select a JPG, PNG or WEBP image.",
                    );
                } else {
                    alert("Please select a JPG, PNG or WEBP image.");
                }

                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {
                previewImage.src = event.target.result;
                imagePreview.style.display = "block";
            };

            reader.readAsDataURL(file);
        });
    }
});
