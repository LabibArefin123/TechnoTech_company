/* =========================================================
   SEO INDEX - COPY METADATA
========================================================= */

document.addEventListener("DOMContentLoaded", function () {
    "use strict";

    const copyButtons = document.querySelectorAll(".seo-copy-btn");

    copyButtons.forEach(function (button) {
        button.addEventListener("click", async function () {
            const text = button.dataset.copy;

            if (!text) return;

            try {
                await navigator.clipboard.writeText(text);

                if (typeof Swal !== "undefined") {
                    Swal.fire({
                        toast: true,
                        position: "top-end",
                        icon: "success",
                        title: "Copied successfully",
                        showConfirmButton: false,
                        timer: 1800,
                        timerProgressBar: true,
                    });
                }
            } catch (error) {
                const textarea = document.createElement("textarea");

                textarea.value = text;
                textarea.style.position = "fixed";
                textarea.style.opacity = "0";

                document.body.appendChild(textarea);

                textarea.select();

                try {
                    document.execCommand("copy");
                } finally {
                    textarea.remove();
                }
            }
        });
    });
});
