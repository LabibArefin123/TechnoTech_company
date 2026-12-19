document.addEventListener("DOMContentLoaded", function () {
    const authCards = document.querySelectorAll(".auth-layout-card");

    if (!authCards.length) return;

    authCards.forEach(function (container) {
        const switchButton = container.querySelector(".auth-panel-switch");
        const aboutPanel = container.querySelector(".about-slider");
        const formPanel = container.querySelector(
            ".login-panel, .register-panel",
        );

        if (!switchButton || !aboutPanel || !formPanel) return;

        let currentView = "split";

        function updateSwitchPosition() {
            const isMobile = window.innerWidth <= 850;

            if (isMobile) {
                if (currentView === "split") {
                    const top = aboutPanel.offsetHeight;

                    switchButton.style.setProperty(
                        "--auth-switch-top",
                        `${top}px`,
                    );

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

        function updateArrow() {
            const isCompanyView = currentView === "company";

            const label = isCompanyView
                ? "Show form"
                : "Show company information";

            switchButton.setAttribute("aria-label", label);
            switchButton.setAttribute("title", label);

            switchButton.setAttribute(
                "aria-expanded",
                String(currentView !== "split"),
            );
        }

        function switchView() {
            const nextView = currentView === "company" ? "form" : "company";

            container.classList.remove("water-transition");

            void container.offsetWidth;

            container.style.setProperty(
                "--water-x",
                currentView === "split" ? "43%" : "50%",
            );

            container.style.setProperty("--water-y", "50%");

            container.classList.remove(
                "company-view",
                "form-view",
                "login-view",
            );

            container.classList.add("water-transition");

            if (nextView === "company") {
                container.classList.add("company-view");

                if (typeof window.toggleAbout === "function") {
                    window.toggleAbout(true);
                }
            } else {
                container.classList.add("form-view");

                if (container.classList.contains("login-glass")) {
                    container.classList.add("login-view");
                }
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
                event.propertyName === "width" ||
                event.propertyName === "flex-basis"
            ) {
                updateSwitchPosition();
            }
        });

        container.addEventListener("animationend", function (event) {
            if (event.animationName === "loginWaterReveal") {
                container.classList.remove("water-transition");
            }
        });

        // Initial state
        updateArrow();
        updateSwitchPosition();
    });

    if (window.lucide) {
        window.lucide.createIcons();
    }
});
