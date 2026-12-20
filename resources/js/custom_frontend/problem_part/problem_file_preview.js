import {
    formatFileSize,
    getFileIcon,
    getSelectedFiles,
    refreshProblemIcons,
} from "./problem_file_utils.js";

export function initializeFilePreview(modal, progress, pdf) {
    const previewArea = document.getElementById("previewArea");

    const fileInputs = [...modal.querySelectorAll(".file-input")];

    function showEmptyPreview() {
        if (!previewArea) {
            return;
        }

        previewArea.innerHTML = `
            <div class="preview-empty">
                <i data-lucide="file-plus-2"></i>
                <span>No files selected yet</span>
            </div>
        `;

        refreshProblemIcons();
    }

    function renderFiles() {
        if (!previewArea) {
            return;
        }

        pdf.clearObjectUrls();
        pdf.resetPdfPreview();

        const files = getSelectedFiles(fileInputs);

        previewArea.innerHTML = "";

        if (files.length === 0) {
            showEmptyPreview();

            progress.updateProgress(0, "Waiting for file selection...");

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

            // Display the first selected PDF.
            if (index === 0 && pdf.isPdf(file)) {
                pdf.showPdfPreview(file);
            }
        });

        refreshProblemIcons();

        progress.updateProgress(
            100,
            files.length + " file(s) ready for submission.",
        );
    }

    function initializeFileInputs() {
        fileInputs.forEach(function (input) {
            input.addEventListener("change", renderFiles);
        });
    }

    initializeFileInputs();

    return {
        renderFiles,
        showEmptyPreview,
        getFiles: () => getSelectedFiles(fileInputs),
    };
}
