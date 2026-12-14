/* ==========================================
   Activity Logs - Details Modal
========================================== */

$(document).ready(function () {
    "use strict";

    let currentJSON = "";

    const modal = $("#propertyModal");

    // ==========================================
    // Format JSON
    // ==========================================

    function formatJSON(data) {
        try {
            return JSON.stringify(data ?? {}, null, 4);
        } catch (error) {
            return "{}";
        }
    }

    // ==========================================
    // Create Comparison Panel
    // ==========================================

    function createPanel(title, data, type) {
        const panel = $("<div>", {
            class: "change-panel " + type + "-panel",
        });

        const heading = $("<h6>").text(title);

        const content = $("<pre>").text(formatJSON(data));

        panel.append(heading, content);

        return panel;
    }

    // ==========================================
    // Show Activity Details
    // ==========================================

    modal.on("show.bs.modal", function (event) {
        const button = $(event.relatedTarget);

        const id = button.attr("data-id");

        let properties = button.attr("data-properties");

        // Parse JSON safely.
        try {
            properties = JSON.parse(properties || "{}");
        } catch (error) {
            console.error("[Activity Logs] Invalid properties JSON:", error);

            properties = {};
        }

        // Store full JSON.
        currentJSON = formatJSON(properties);

        $("#modalProperties").text(currentJSON);

        // ==========================================
        // Old / New Comparison
        // ==========================================

        const highlight = $("#changeHighlight");

        highlight.empty();

        const oldValues = properties.old || {};

        const newValues = properties.attributes || {};

        const hasOld = Object.keys(oldValues).length > 0;

        const hasNew = Object.keys(newValues).length > 0;

        if (hasOld || hasNew) {
            const row = $("<div>", {
                class: "row",
            });

            if (hasOld) {
                row.append(
                    $("<div>", {
                        class: "col-md-6 mb-3",
                    }).append(createPanel("Previous Values", oldValues, "old")),
                );
            }

            if (hasNew) {
                row.append(
                    $("<div>", {
                        class: "col-md-6 mb-3",
                    }).append(createPanel("Updated Values", newValues, "new")),
                );
            }

            highlight.append(row);
        } else {
            highlight.append(
                $("<div>", {
                    class: "modal-empty-state",
                }).text("No change data available for this activity."),
            );
        }

        // ==========================================
        // Delete URL
        // ==========================================

        const deleteUrl = window.activityLogConfig?.deleteUrl;

        if (deleteUrl && id) {
            $("#deleteForm").attr(
                "action",

                deleteUrl.replace("__ID__", encodeURIComponent(id)),
            );
        } else {
            $("#deleteForm").removeAttr("action");
        }
    });

    // ==========================================
    // Copy JSON
    // ==========================================

    $("#copyJSONBtn").on("click", async function () {
        if (!currentJSON) {
            return;
        }

        const button = $(this);

        const originalHTML = button.html();

        try {
            if (navigator.clipboard && window.isSecureContext) {
                await navigator.clipboard.writeText(currentJSON);
            } else {
                const textarea = $("<textarea>")
                    .val(currentJSON)
                    .css({
                        position: "fixed",
                        opacity: 0,
                    })
                    .appendTo("body");

                textarea[0].select();

                const copied = document.execCommand("copy");

                textarea.remove();

                if (!copied) {
                    throw new Error("Copy failed.");
                }
            }

            button
                .html('<i class="fas fa-check mr-1"></i> Copied')
                .prop("disabled", true);

            setTimeout(function () {
                button.html(originalHTML).prop("disabled", false);
            }, 1500);
        } catch (error) {
            console.error("[Activity Logs] Copy failed:", error);

            if (typeof toastr !== "undefined") {
                toastr.error("Unable to copy JSON.");
            } else {
                alert("Unable to copy JSON.");
            }
        }
    });

    // ==========================================
    // Delete Confirmation
    // ==========================================

    $("#deleteForm").on("submit", function (e) {
        if (!$(this).attr("action")) {
            e.preventDefault();

            alert("Activity log ID is missing.");

            return false;
        }

        if (!confirm("Are you sure you want to delete this activity log?")) {
            e.preventDefault();

            return false;
        }
    });

    // ==========================================
    // Reset Modal
    // ==========================================

    modal.on("hidden.bs.modal", function () {
        currentJSON = "";

        $("#changeHighlight").empty();

        $("#modalProperties").text("");

        $("#deleteForm").removeAttr("action");

        $("#copyJSONBtn")
            .html('<i class="fas fa-copy mr-1"></i> Copy JSON')
            .prop("disabled", false);
    });

    console.log("[Activity Logs] Details modal initialized successfully.");
});
