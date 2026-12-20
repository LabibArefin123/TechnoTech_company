import { refreshProblemIcons } from "./problem_file_utils.js";
import { initializeProblemProgress } from "./problem_progress.js";
import { initializePdfPreview } from "./problem_pdf_preview.js";
import { initializeFilePreview } from "./problem_file_preview.js";
import { initializeProblemForm } from "./problem_form.js";
import { initializeProblemModal } from "./problem_modal.js";

document.addEventListener("DOMContentLoaded", function () {
    const modal = document.getElementById("problemModal");

    if (!modal) {
        return;
    }

    const form = document.getElementById("problemReportForm");

    // Initialize icons.
    refreshProblemIcons();

    // Initialize progress system.
    const progress = initializeProblemProgress(modal);

    // Initialize PDF preview.
    const pdf = initializePdfPreview(modal);

    // Initialize file preview.
    const files = initializeFilePreview(modal, progress, pdf);

    // Initialize form submission.
    const problemForm = initializeProblemForm(form, progress, files);

    // Modal reset.
    function resetModal() {
        if (form) {
            form.reset();
        }

        pdf.clearObjectUrls();
        pdf.resetPdfPreview();

        files.showEmptyPreview();

        progress.updateProgress(0, "Waiting for file selection...");

        problemForm.resetButton();

        refreshProblemIcons();
    }

    // Initialize modal controls.
    initializeProblemModal(modal, resetModal, problemForm.isSubmitting);
});
