document.addEventListener("DOMContentLoaded", function () {
    "use strict";

    const page = document.getElementById("doctorSchedulePage");

    if (!page) return;

    const switchButtons = page.querySelectorAll("[data-view-target]");
    const viewPanels = page.querySelectorAll("[data-view-panel]");

    if (!switchButtons.length || !viewPanels.length) return;

    const validViews = ["calendar", "cards"];

    function setView(view) {
        if (!validViews.includes(view)) {
            view = "calendar";
        }

        page.dataset.view = view;

        switchButtons.forEach(function (button) {
            const isActive = button.dataset.viewTarget === view;

            button.classList.toggle("active", isActive);
            button.setAttribute("aria-pressed", isActive ? "true" : "false");
        });

        viewPanels.forEach(function (panel) {
            const isVisible = panel.dataset.viewPanel === view;

            panel.hidden = !isVisible;
            panel.setAttribute("aria-hidden", isVisible ? "false" : "true");
        });

        try {
            sessionStorage.setItem("doctorScheduleView", view);
        } catch (error) {
            // Continue without session storage.
        }
    }

    switchButtons.forEach(function (button) {
        button.addEventListener("click", function () {
            setView(button.dataset.viewTarget);
        });
    });

    // Restore the last selected view; calendar is the default.
    let initialView = "calendar";

    try {
        const savedView = sessionStorage.getItem("doctorScheduleView");

        if (validViews.includes(savedView)) {
            initialView = savedView;
        }
    } catch (error) {
        // Continue with calendar as the default.
    }

    setView(initialView);
});
