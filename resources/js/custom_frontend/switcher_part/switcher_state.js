export function updateArrow(switchButton, currentView) {
    const isCompanyView = currentView === "company";
    const label = isCompanyView ? "Show form" : "Show company information";
    switchButton.setAttribute("aria-label", label);
    switchButton.setAttribute("title", label);
    switchButton.setAttribute("aria-expanded", String(currentView !== "split"));
}

export function updatePanelState(container, nextView) {
    container.classList.remove("company-view", "form-view", "login-view");

    if (nextView === "company") {
        container.classList.add("company-view");

        if (typeof window.toggleAbout === "function") {
            window.toggleAbout(true);
        }

        return;
    }

    container.classList.add("form-view");

    if (container.classList.contains("login-glass")) {
        container.classList.add("login-view");
    }
}

export function refreshSwitcherIcons() {
    if (window.lucide) {
        window.lucide.createIcons();
    }
}
