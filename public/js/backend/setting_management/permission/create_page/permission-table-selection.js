/**
 * Permission Table Selection
 * Handles checkbox selection and Shift + Click.
 */

$(document).ready(function () {
    "use strict";
    let lastChecked = null;
    const table = $("#dataTables");
    const checkboxSelector = ".row-checkbox";

    //  Update Select All Checkbox
    function updateSelectAllCheckbox() {
        const checkboxes = table.find(checkboxSelector);
        const total = checkboxes.length;
        const checked = checkboxes.filter(":checked").length;

        $("#select-all")
            .prop("checked", total > 0 && total === checked)
            .prop("indeterminate", checked > 0 && checked < total);
    }

    // Shift + Click Row Selection
    table.on("click", checkboxSelector, function (e) {
        const checkboxes = table.find(checkboxSelector);
        if (lastChecked && e.shiftKey) {
            const start = checkboxes.index(this);

            const end = checkboxes.index(lastChecked);

            if (start !== -1 && end !== -1) {
                checkboxes
                    .slice(Math.min(start, end), Math.max(start, end) + 1)
                    .prop("checked", lastChecked.checked);
            }
        }

        lastChecked = this;
        updateSelectAllCheckbox();
    });

    // ==========================================
    // Select / Deselect All
    // ==========================================

    $("#select-all").on("change", function () {
        table.find(checkboxSelector).prop("checked", this.checked);

        $(this).prop("indeterminate", false);
    });

    // ==========================================
    // Individual Checkbox Changes
    // ==========================================

    table.on("change", checkboxSelector, function () {
        updateSelectAllCheckbox();
    });

    // ==========================================
    // DataTables Redraw Support
    // ==========================================

    table.on("draw.dt", function () {
        lastChecked = null;

        updateSelectAllCheckbox();
    });

    // ==========================================
    // Initial State
    // ==========================================

    updateSelectAllCheckbox();

    console.log("[Permission Management] Selection initialized.");
});
