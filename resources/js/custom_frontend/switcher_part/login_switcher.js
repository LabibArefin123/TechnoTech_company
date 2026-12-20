import { initializeSwitcher } from "./switcher_controller.js";

import { refreshSwitcherIcons } from "./switcher_state.js";

document.addEventListener("DOMContentLoaded", function () {
    const authCards = document.querySelectorAll(".auth-layout-card");

    if (!authCards.length) {
        return;
    }

    authCards.forEach(function (container) {
        initializeSwitcher(container);
    });

    refreshSwitcherIcons();
});
