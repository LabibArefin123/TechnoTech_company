import { updateSwitchPosition } from "./switcher_position.js";

import {
    updateArrow,
    updatePanelState,
    refreshSwitcherIcons,
} from "./switcher_state.js";

import { initializeSwitcherEvents } from "./switcher_events.js";

export function initializeSwitcher(container) {
    const switchButton = container.querySelector(".auth-panel-switch");
    const aboutPanel = container.querySelector(".about-slider");
    const formPanel = container.querySelector(".login-panel, .register-panel");

    if (!switchButton || !aboutPanel || !formPanel) {
        return;
    }

    let currentView = "split";

    function getCurrentView() {
        return currentView;
    }

    function handleSwitch() {
        const nextView = currentView === "company" ? "form" : "company";

        // Restart water transition.
        container.classList.remove("water-transition");
        void container.offsetWidth;
        container.style.setProperty(
            "--water-x",
            currentView === "split" ? "43%" : "50%",
        );

        container.style.setProperty("--water-y", "50%");

        // Apply the next panel state.
        updatePanelState(container, nextView);

        // Update current view.
        currentView = nextView;

        // Update button and position.
        updateArrow(switchButton, currentView);

        updateSwitchPosition(container, switchButton, aboutPanel, currentView);

        // Activate water transition.
        container.classList.add("water-transition");
        refreshSwitcherIcons();
        switchButton.blur();
    }

    // Switch button click.
    switchButton.addEventListener("click", handleSwitch);

    // Initialize responsive events.
    initializeSwitcherEvents(
        container,
        switchButton,
        aboutPanel,
        getCurrentView,
    );

    // Initial state.
    updateArrow(switchButton, currentView);

    updateSwitchPosition(container, switchButton, aboutPanel, currentView);
}
