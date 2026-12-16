/* ==========================================
   ORGANIZATION FORM - FILE PREVIEW
========================================== */

document.addEventListener("DOMContentLoaded", function () {
    const fileInput = document.getElementById("organization_picture");
    const previewContainer = document.getElementById(
        "organizationUploadPreview",
    );

    if (!fileInput || !previewContainer) return;

    let currentObjectUrl = null;

    function showPlaceholder() {
        previewContainer.innerHTML = `
            <div class="organization-preview-placeholder">
                <i class="fas fa-cloud-upload-alt"></i>
                <span>Selected file preview will appear here.</span>
            </div>
        `;
    }

    fileInput.addEventListener("change", function () {
        const file = this.files && this.files[0];

        if (currentObjectUrl) {
            URL.revokeObjectURL(currentObjectUrl);
            currentObjectUrl = null;
        }

        if (!file) {
            showPlaceholder();
            return;
        }

        const extension = file.name.split(".").pop().toLowerCase();

        const allowedExtensions = ["jpg", "jpeg", "png", "webp", "pdf"];

        if (!allowedExtensions.includes(extension)) {
            this.value = "";
            showPlaceholder();
            alert("Please select a JPG, JPEG, PNG, WEBP or PDF file.");
            return;
        }

        currentObjectUrl = URL.createObjectURL(file);

        if (extension === "pdf") {
            previewContainer.innerHTML = `
                <div class="organization-preview-file">
                    <i class="fas fa-file-pdf"></i>
                    <span>${escapeFileName(file.name)}</span>
                </div>
            `;
        } else {
            const image = document.createElement("img");

            image.src = currentObjectUrl;
            image.alt = "Organization Logo Preview";
            image.className = "organization-preview-image";

            previewContainer.innerHTML = "";
            previewContainer.appendChild(image);
        }
    });

    function escapeFileName(name) {
        const element = document.createElement("span");
        element.textContent = name;
        return element.innerHTML;
    }
});
