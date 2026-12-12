/* =========================================================
   SEO EDIT - FORM INTERACTIONS
========================================================= */

document.addEventListener("DOMContentLoaded", function () {
    "use strict";

    const fields = [
        {
            input: "meta_title",
            counter: "titleCount",
        },
        {
            input: "meta_description",
            counter: "descriptionCount",
        },
    ];

    fields.forEach(function (field) {
        const input = document.getElementById(field.input);
        const counter = document.getElementById(field.counter);

        if (!input || !counter) return;

        function updateCounter() {
            counter.textContent = input.value.length;
        }

        input.addEventListener("input", updateCounter);

        updateCounter();
    });
});
