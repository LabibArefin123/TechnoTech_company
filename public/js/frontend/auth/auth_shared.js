/**
 * Shared Authentication Interactions
 * Company information expansion for Login, Register and other auth pages.
 */

(function () {
    "use strict";

    if (typeof window.toggleAbout !== "function") {
        window.toggleAbout = function (showFull) {
            const shortContent = document.getElementById("aboutShort");
            const fullContent = document.getElementById("aboutFull");

            if (!shortContent || !fullContent) {
                return;
            }

            if (showFull) {
                shortContent.style.display = "none";
                fullContent.style.display = "block";
            } else {
                shortContent.style.display = "";
                fullContent.style.display = "none";
            }
        };
    }
})();
