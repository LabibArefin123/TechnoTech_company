/* =========================================================
   DEVELOPER MODE - KEYBOARD ACTIVATION
========================================================= */

(function () {
    "use strict";

    let typedKeys = "";
    let developerUnlocked = false;
    let requestPending = false;

    const triggerWord = "developer";

    function showDeveloperPrompt() {
        if (
            typeof Swal === "undefined" ||
            developerUnlocked ||
            requestPending
        ) {
            return;
        }

        Swal.fire({
            title: "Developer Access",
            text: "Enter your developer access key to continue.",
            input: "password",
            inputPlaceholder: "Enter access key",
            inputAttributes: {
                autocomplete: "off",
                autocapitalize: "off",
            },
            showCancelButton: true,
            confirmButtonText: "Activate Developer Mode",
            cancelButtonText: "Cancel",
            confirmButtonColor: "#198754",
            showLoaderOnConfirm: true,

            preConfirm: async (unlockKey) => {
                if (!unlockKey) {
                    Swal.showValidationMessage("Please enter your access key.");

                    return false;
                }

                requestPending = true;

                try {
                    const csrfToken = document.querySelector(
                        'meta[name="csrf-token"]',
                    )?.content;

                    const response = await fetch("/developer-unlock", {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": csrfToken,
                            "Content-Type": "application/json",
                            Accept: "application/json",
                        },
                        body: JSON.stringify({
                            unlock_key: unlockKey,
                        }),
                    });

                    const data = await response.json();

                    if (!response.ok || data.status !== "ok") {
                        throw new Error(
                            data.message || "Developer activation failed.",
                        );
                    }

                    developerUnlocked = true;

                    return data;
                } catch (error) {
                    requestPending = false;

                    Swal.showValidationMessage(error.message);

                    return false;
                }
            },

            allowOutsideClick: () => !Swal.isLoading(),
        }).then((result) => {
            if (!result.isConfirmed || !result.value) {
                requestPending = false;
                return;
            }

            Swal.fire({
                toast: true,
                position: "top-start",
                icon: "success",
                title: "Developer Mode Activated",
                text: "You can now access the authentication pages.",
                showConfirmButton: false,
                timer: 1800,
            });

            setTimeout(() => {
                window.location.href = result.value.redirect || "/login";
            }, 1000);
        });
    }

    document.addEventListener("keydown", function (event) {
        if (
            event.ctrlKey ||
            event.altKey ||
            event.metaKey ||
            event.key.length !== 1
        ) {
            return;
        }

        typedKeys += event.key.toLowerCase();

        typedKeys = typedKeys.slice(-triggerWord.length);

        if (typedKeys === triggerWord) {
            typedKeys = "";

            showDeveloperPrompt();
        }
    });
})();
    