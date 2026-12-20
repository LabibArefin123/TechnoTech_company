import { refreshProblemIcons } from "./problem_file_utils.js";

export function initializeProblemForm(form, progress, files) {
    const submitBtn = document.getElementById("submitProblemBtn");

    if (!form) {
        return {
            resetButton: function () {},
        };
    }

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

        progress.updateProgress(
            files.getFiles().length ? 100 : 0,
            "Submitting your problem report...",
        );

        refreshProblemIcons();

        // Allow normal Laravel form submission.
        // Do not preventDefault or simulate upload completion.
    });

    function resetButton() {
        if (submitBtn) {
            submitBtn.disabled = false;

            submitBtn.innerHTML = `
                <i data-lucide="send"></i>
                <span>Submit Problem Report</span>
            `;
        }

        refreshProblemIcons();
    }

    return {
        resetButton,
        isSubmitting: () => submitBtn?.disabled || false,
    };
}
