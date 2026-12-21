<div class="modal fade dc-modal" id="deleteConfirmModal" tabindex="-1"
    aria-labelledby="deleteConfirmModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="dc-modal-header">
                <div class="dc-modal-heading">
                    <div class="dc-modal-icon">
                        <i class="fas fa-trash-alt"></i>
                    </div>

                    <div>
                        <h5 id="deleteConfirmModalLabel">Confirm Delete</h5>
                        <span>This action requires your confirmation.</span>
                    </div>
                </div>

                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            <div class="dc-modal-body">
                <div class="dc-warning-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>

                <h5 id="deleteConfirmTitle">Are you sure?</h5>

                <p id="deleteConfirmMessage">
                    This record will be permanently deleted. This action cannot be undone.
                </p>
            </div>

            <div class="dc-modal-footer">
                <button type="button" class="dc-btn dc-btn-cancel" data-bs-dismiss="modal"
                    id="deleteConfirmCancel">
                    Cancel
                </button>

                <button type="button" class="dc-btn dc-btn-delete" id="deleteConfirmSubmit">
                    <i class="fas fa-trash-alt"></i>
                    <span id="deleteConfirmButtonText">Delete</span>
                </button>
            </div>

        </div>
    </div>
</div>