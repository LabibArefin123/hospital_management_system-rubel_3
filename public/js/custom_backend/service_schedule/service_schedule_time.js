document.addEventListener("DOMContentLoaded", function () {
    const timeInput = document.querySelector(
        '.service-schedule-control[name="time"]',
    );

    const modal = document.getElementById("scheduleTimeModal");

    if (!timeInput || !modal) return;

    const message = modal.querySelector("#scheduleTimeMessage");
    const dialog = modal.querySelector(".schedule-time-dialog");

    const closeButtons = modal.querySelec
document.addEventListener("DOMContentLoaded", function () {
    "use strict";

    const timeInput = document.querySelector(
        '.service-schedule-control[type="time"][name="time"]',
    );

    const modal = document.getElementById("scheduleTimeModal");

    if (!timeInput || !modal || !window.ScheduleModal) return;

    const message = modal.querySelector("#scheduleTimeMessage");

    const MIN_TIME = "09:00";
    const MAX_TIME = "18:00";

    // Native input restrictions.
    timeInput.min = MIN_TIME;
    timeInput.max = MAX_TIME;

    function isInvalidTime(value) {
        if (!value) return false;

        return value < MIN_TIME || value > MAX_TIME;
    }

    timeInput.addEventListener("change", function () {
        if (!isInvalidTime(this.value)) return;

        // Clear invalid time.
        this.value = "";

        if (message) {
            message.textContent =
                "Service scheduling is only available between 9:00 AM and 6:00 PM. Please select a valid time.";
        }

        // Open global modal.
        window.ScheduleModal.open(modal, timeInput);
    });
});
torAll("[data-time-close]");

    let previousFocus = null;

    // Allowed scheduling hours
    const MIN_TIME = "09:00";
    const MAX_TIME = "18:00";

    // Set native input limits
    timeInput.min = MIN_TIME;
    timeInput.max = MAX_TIME;

    // Validate selected time
    function isInvalidTime(value) {
        if (!value) return false;

        return value < MIN_TIME || value > MAX_TIME;
    }

    // Open modal
    function openModal() {
        previousFocus = timeInput;

        if (message) {
            message.textContent =
                "Service scheduling is only available between 9:00 AM and 6:00 PM. Please select a valid time.";
        }

        modal.classList.add("show");
        modal.setAttribute("aria-hidden", "false");

        document.body.classList.add("schedule-time-modal-open");

        if (dialog) {
            dialog.focus();
        }
    }

    // Close modal
    function closeModal() {
        if (!modal.classList.contains("show")) return;

        modal.classList.remove("show");
        modal.setAttribute("aria-hidden", "true");

        document.body.classList.remove("schedule-time-modal-open");

        if (previousFocus) {
            previousFocus.focus();
        }
    }

    // Detect invalid time selection
    timeInput.addEventListener("change", function () {
        if (!isInvalidTime(this.value)) return;

        // Clear invalid time
        this.value = "";

        // Display warning
        openModal();
    });

    // Close buttons and backdrop
    closeButtons.forEach(function (button) {
        button.addEventListener("click", closeModal);
    });

    // Escape key
    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape" && modal.classList.contains("show")) {
            closeModal();
        }
    });
});
