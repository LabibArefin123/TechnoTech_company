document.addEventListener("DOMContentLoaded", function () {
    const modal = document.getElementById("problemModal");

    if (!modal) return;

    const form = document.getElementById("problemReportForm");

    const openBtn = document.getElementById("openProblemBtn");
    const closeBtn = document.getElementById("closeModalBtn");
    const cancelBtn = document.getElementById("cancelProblemBtn");

    const circle = modal.querySelector(".progress-ring .progress");
    const progressText = document.getElementById("progressText");
    const progressPercentage = document.getElementById("progressPercentage");
    const progressBar = document.getElementById("progressBar");
    const progressMessage = document.getElementById("progressMessage");

    const previewArea = document.getElementById("previewArea");
    const pdfViewer = document.getElementById("pdfViewer");
    const pdfPlaceholder = document.getElementById("pdfPlaceholder");

    const submitBtn = document.getElementById("submitProblemBtn");

    const fileInputs = [...modal.querySelectorAll(".file-input")];

    const circumference = 2 * Math.PI * 50;

    let objectUrls = [];

    // ------------------------------------
    // LUCIDE ICON INITIALIZATION
    // ------------------------------------

    function refreshIcons() {
        if (window.lucide) {
            window.lucide.createIcons();
        }
    }

    refreshIcons();

    // ------------------------------------
    // MODAL OPEN / CLOSE
    // ------------------------------------

    function openModal() {
        modal.classList.add("show");

        document.body.classList.add("problem-modal-open");

        refreshIcons();
    }

    function closeModal() {
        modal.classList.remove("show");

        document.body.classList.remove("problem-modal-open");
    }

    if (openBtn) {
        openBtn.addEventListener("click", openModal);
    }

    if (closeBtn) {
        closeBtn.addEventListener("click", closeModal);
    }

    if (cancelBtn) {
        cancelBtn.addEventListener("click", closeModal);
    }

    modal.addEventListener("click", function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape" && modal.classList.contains("show")) {
            closeModal();
        }
    });

    // ------------------------------------
    // PROGRESS SYSTEM
    // ------------------------------------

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

    // ------------------------------------
    // FILE SIZE FORMATTER
    // ------------------------------------

    function formatFileSize(bytes) {
        if (bytes < 1024) {
            return bytes + " B";
        }

        if (bytes < 1024 * 1024) {
            return (bytes / 1024).toFixed(1) + " KB";
        }

        return (bytes / (1024 * 1024)).toFixed(2) + " MB";
    }

    // ------------------------------------
    // CLEAN TEMPORARY PDF URLS
    // ------------------------------------

    function clearObjectUrls() {
        objectUrls.forEach(function (url) {
            URL.revokeObjectURL(url);
        });

        objectUrls = [];
    }

    // ------------------------------------
    // FILE TYPE ICON
    // ------------------------------------

    function getFileIcon(file) {
        if (file.type.startsWith("image/")) {
            return "image";
        }

        if (
            file.type === "application/pdf" ||
            file.name.toLowerCase().endsWith(".pdf")
        ) {
            return "file-pdf";
        }

        return "file-text";
    }

    // ------------------------------------
    // EMPTY PREVIEW
    // ------------------------------------

    function showEmptyPreview() {
        previewArea.innerHTML = `
            <div class="preview-empty">
                <i data-lucide="file-plus-2"></i>
                <span>No files selected yet</span>
            </div>
        `;

        refreshIcons();
    }

    // ------------------------------------
    // PDF PREVIEW
    // ------------------------------------

    function showPdfPreview(file) {
        if (!pdfViewer || !pdfPlaceholder) return;

        if (
            file.type !== "application/pdf" &&
            !file.name.toLowerCase().endsWith(".pdf")
        ) {
            return;
        }

        const url = URL.createObjectURL(file);

        objectUrls.push(url);

        pdfViewer.src = url;

        pdfViewer.style.display = "block";

        pdfPlaceholder.style.display = "none";
    }

    function resetPdfPreview() {
        if (!pdfViewer || !pdfPlaceholder) return;

        pdfViewer.src = "about:blank";

        pdfViewer.style.display = "none";

        pdfPlaceholder.style.display = "flex";
    }

    // ------------------------------------
    // COLLECT FILES FROM ALL INPUTS
    // ------------------------------------

    function getSelectedFiles() {
        return fileInputs.flatMap(function (input) {
            return Array.from(input.files || []);
        });
    }

    // ------------------------------------
    // RENDER FILE PREVIEW
    // ------------------------------------

    function renderFiles() {
        if (!previewArea) return;

        clearObjectUrls();

        resetPdfPreview();

        const files = getSelectedFiles();

        previewArea.innerHTML = "";

        if (files.length === 0) {
            showEmptyPreview();

            updateProgress(0, "Waiting for file selection...");

            return;
        }

        files.forEach(function (file, index) {
            const item = document.createElement("div");

            item.className = "preview-item";

            const iconWrapper = document.createElement("div");

            iconWrapper.className = "preview-item-icon";

            const icon = document.createElement("i");

            icon.setAttribute("data-lucide", getFileIcon(file));

            iconWrapper.appendChild(icon);

            const details = document.createElement("div");

            details.className = "preview-item-details";

            const name = document.createElement("strong");

            name.textContent = file.name;

            const size = document.createElement("small");

            size.textContent = formatFileSize(file.size);

            details.appendChild(name);
            details.appendChild(size);

            item.appendChild(iconWrapper);
            item.appendChild(details);

            previewArea.appendChild(item);

            // First selected PDF is shown in the viewer.
            if (index === 0 && getFileIcon(file) === "file-pdf") {
                showPdfPreview(file);
            }
        });

        refreshIcons();

        updateProgress(100, files.length + " file(s) ready for submission.");
    }

    // ------------------------------------
    // FILE INPUT EVENTS
    // ------------------------------------

    fileInputs.forEach(function (input) {
        input.addEventListener("change", function () {
            renderFiles();
        });
    });

    // ------------------------------------
    // FORM SUBMISSION
    // ------------------------------------

    if (form) {
        form.addEventListener("submit", function (event) {
            if (!form.checkValidity()) {
                return;
            }

            if (submitBtn) {
                submitBtn.disabled = true;

                submitBtn.innerHTML = `
                    <i data-lucide="loader-circle"></i>
                    <span>Submitting Report...</span>
                `;
            }

            updateProgress(
                getSelectedFiles().length ? 100 : 0,
                "Submitting your problem report...",
            );

            refreshIcons();

            // Allow normal Laravel form submission.
            // Do not preventDefault or simulate upload completion.
        });
    }

    // ------------------------------------
    // MODAL RESET WHEN CLOSED
    // ------------------------------------

    function resetModal() {
        if (form) {
            form.reset();
        }

        clearObjectUrls();

        resetPdfPreview();

        showEmptyPreview();

        updateProgress(0, "Waiting for file selection...");

        if (submitBtn) {
            submitBtn.disabled = false;

            submitBtn.innerHTML = `
                <i data-lucide="send"></i>
                <span>Submit Problem Report</span>
            `;
        }

        refreshIcons();
    }

    // Reset only when manually closing, not while submitting.
    [closeBtn, cancelBtn].forEach(function (button) {
        if (button) {
            button.addEventListener("click", function () {
                if (!submitBtn?.disabled) {
                    resetModal();
                }
            });
        }
    });
});
