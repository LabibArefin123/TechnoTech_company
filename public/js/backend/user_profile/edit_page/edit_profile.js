document.addEventListener("DOMContentLoaded", function () {
    const imageInput = document.getElementById("profile_picture");
    const imagePreview = document.getElementById("profileImagePreview");
    const imageName = document.getElementById("selectedImageName");
    const resetButton = document.getElementById("resetProfileImage");

    if (!imageInput || !imagePreview) return;

    const originalImage = imagePreview.src;

    let previewUrl = null;

    imageInput.addEventListener("change", function () {
        const file = this.files[0];

        if (!file) return;

        const allowedTypes = [
            "image/jpeg",
            "image/png",
            "image/jpg",
            "image/webp",
        ];

        if (!allowedTypes.includes(file.type)) {
            alert("Please select a valid JPG, JPEG, PNG, or WEBP image.");

            this.value = "";

            return;
        }

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
        }

        previewUrl = URL.createObjectURL(file);

        imagePreview.src = previewUrl;

        if (imageName) {
            imageName.textContent = file.name;
        }
    });

    if (resetButton) {
        resetButton.addEventListener("click", function () {
            imageInput.value = "";

            imagePreview.src = originalImage;

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
                previewUrl = null;
            }

            if (imageName) {
                imageName.textContent = "No new image selected";
            }
        });
    }

    imagePreview.addEventListener("error", function () {
        this.src = "/uploads/images/default.jpg";
    });

    window.addEventListener("beforeunload", function () {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
        }
    });
});
