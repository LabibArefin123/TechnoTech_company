import { updateSwitchPosition } from "./switcher_position.js";

export function initializeSwitcherEvents(
    container,
    switchButton,
    aboutPanel,
    getCurrentView,
) {
    function handleResize() {
        updateSwitchPosition(
            container,
            switchButton,
            aboutPanel,
            getCurrentView(),
        );
    }

    function handleTransitionEnd(event) {
        if (
            event.propertyName === "width" ||
            event.propertyName === "flex-basis"
        ) {
            handleResize();
        }
    }

    function handleAnimationEnd(event) {
        if (event.animationName === "loginWaterReveal") {
            container.classList.remove("water-transition");
        }
    }

    window.addEventListener("resize", handleResize);
    container.addEventListener("transitionend", handleTransitionEnd);
    container.addEventListener("animationend", handleAnimationEnd);
    return {
        handleResize,
    };
}
