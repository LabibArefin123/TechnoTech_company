import { refreshProblemIcons } from "./problem_file_utils.js";

export function initializeProblemModal(modal, resetModal, isSubmitting) {
    const openBtn = document.getElementById("openProblemBtn");
    const closeBtn = document.getElementById("closeModalBtn");
    const cancelBtn = document.getElementById("cancelProblemBtn");

    function openModal() {
        modal.classList.add("show");

        document.body.classList.add("problem-modal-open");

        refreshProblemIcons();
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

    // Close when clicking outside the modal content.
    modal.addEventListener("click", function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    // Close with Escape.
    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape" && modal.classList.contains("show")) {
            closeModal();
        }
    });

    // Reset only when manually closing with close/cancel buttons.
    [closeBtn, cancelBtn].forEach(function (button) {
        if (button) {
            button.addEventListener("click", function () {
                if (!isSubmitting()) {
                    resetModal();
                }
            });
        }
    });

    return {
        openModal,
        closeModal,
    };
}
