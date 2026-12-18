document.addEventListener("DOMContentLoaded", function () {
    const container = document.getElementById("sliderContainer");
    const switchButton = document.getElementById("loginPanelSwitch");
    const aboutPanel = container?.querySelector(".about-slider");
    const loginPanel = container?.querySelector(".login-panel");

    if (!container || !switchButton || !aboutPanel || !loginPanel) {
        return;
    }

    let currentView = "split";

    function updateSwitchPosition() {
        if (window.innerWidth <= 850) {
            if (currentView === "split") {
                switchButton.style.top = `${aboutPanel.offsetHeight}px`;
                switchButton.style.left = "50%";
            } else {
                switchButton.style.top = "50%";
                switchButton.style.left = "50%";
            }
        } else {
            switchButton.style.top = "50%";

            if (currentView === "split") {
                switchButton.style.left = "43%";
            } else {
                switchButton.style.left = "50%";
            }
        }
    }

    function updateArrow() {
        const isCompanyView = currentView === "company";

        switchButton.setAttribute(
            "aria-label",
            isCompanyView
                ? "Show login credentials"
                : "Show company information",
        );

        switchButton.setAttribute(
            "title",
            isCompanyView
                ? "Show login credentials"
                : "Show company information",
        );

        switchButton.setAttribute(
            "aria-expanded",
            String(currentView !== "split"),
        );
    }

    function switchView() {
        const nextView = currentView === "company" ? "login" : "company";

        container.classList.remove("water-transition");
        void container.offsetWidth;

        container.style.setProperty(
            "--water-x",
            currentView === "split" ? "43%" : "50%",
        );

        container.style.setProperty("--water-y", "50%");

        container.classList.add("water-transition");

        container.classList.remove("company-view", "login-view");

        if (nextView === "company") {
            container.classList.add("company-view");

            // Show the expanded company information.
            if (typeof window.toggleAbout === "function") {
                window.toggleAbout(true);
            }
        } else {
            container.classList.add("login-view");
        }

        currentView = nextView;

        updateArrow();
        updateSwitchPosition();

        if (window.lucide) {
            window.lucide.createIcons();
        }

        switchButton.blur();
    }

    switchButton.addEventListener("click", switchView);

    window.addEventListener("resize", updateSwitchPosition);

    container.addEventListener("transitionend", function (event) {
        if (
            event.propertyName === "flex-basis" ||
            event.propertyName === "width"
        ) {
            updateSwitchPosition();
        }
    });

    container.addEventListener("animationend", function (event) {
        if (event.animationName === "loginWaterReveal") {
            container.classList.remove("water-transition");
        }
    });

    updateArrow();
    updateSwitchPosition();

    if (window.lucide) {
        window.lucide.createIcons();
    }
});
