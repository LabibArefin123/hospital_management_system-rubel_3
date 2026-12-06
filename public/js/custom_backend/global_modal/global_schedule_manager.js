(function () {
    "use strict";

    const MODAL_SELECTORS = ["#scheduleOffdayModal", "#scheduleTimeModal"];

    const previousFocus = new WeakMap();

    function getOpenModals() {
        return MODAL_SELECTORS.map((selector) =>
            document.querySelector(selector),
        ).filter((modal) => modal && modal.classList.contains("show"));
    }

    function updateBodyScroll() {
        const hasOpenModal = getOpenModals().length > 0;

        document.body.classList.toggle("schedule-modal-open", hasOpenModal);

        document.body.classList.toggle(
            "schedule-time-modal-open",
            hasOpenModal,
        );
    }

    function close(modal, restoreFocus = true) {
        if (!modal || !modal.classList.contains("show")) return;

        modal.classList.remove("show");
        modal.setAttribute("aria-hidden", "true");

        updateBodyScroll();

        if (restoreFocus) {
            const trigger = previousFocus.get(modal);

            if (trigger && trigger.isConnected && !getOpenModals().length) {
                trigger.focus();
            }
        }
    }

    function open(modal, trigger = document.activeElement) {
        if (!modal) return;

        // Close another scheduling modal if already open.
        getOpenModals().forEach(function (openModal) {
            if (openModal !== modal) {
                close(openModal, false);
            }
        });

        previousFocus.set(modal, trigger);

        modal.classList.add("show");
        modal.setAttribute("aria-hidden", "false");

        updateBodyScroll();

        const dialog = modal.querySelector('[role="dialog"]');

        if (dialog) {
            requestAnimationFrame(function () {
                dialog.focus();
            });
        }
    }

    // Global close buttons and backdrop handling.
    document.addEventListener("click", function (event) {
        const closeButton = event.target.closest(
            "[data-offday-close], [data-time-close]",
        );

        if (!closeButton) return;

        const modal = closeButton.closest(
            "#scheduleOffdayModal, #scheduleTimeModal",
        );

        if (modal) {
            close(modal);
        }
    });

    // Escape key handling.
    document.addEventListener("keydown", function (event) {
        if (event.key !== "Escape") return;

        const openModals = getOpenModals();

        if (!openModals.length) return;

        event.preventDefault();

        close(openModals[openModals.length - 1]);
    });

    // Public API.
    window.ScheduleModal = {
        open: open,
        close: close,
    };
})();
