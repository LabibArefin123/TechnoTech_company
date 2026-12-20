export function updateSwitchPosition(
    container,
    switchButton,
    aboutPanel,
    currentView,
) {
    const isMobile = window.innerWidth <= 850;

    if (isMobile) {
        if (currentView === "split") {
            const top = aboutPanel.offsetHeight;

            switchButton.style.setProperty("--auth-switch-top", `${top}px`);

            switchButton.style.top = `${top}px`;
        } else {
            switchButton.style.top = "50%";
        }

        switchButton.style.left = "50%";

        return;
    }

    switchButton.style.top = "50%";

    if (currentView === "split") {
        const cardWidth = container.getBoundingClientRect().width;
        const aboutWidth = aboutPanel.getBoundingClientRect().width;
        const position = (aboutWidth / cardWidth) * 100;
        switchButton.style.left = `${position}%`;
    } else {
        switchButton.style.left = "50%";
    }
}
