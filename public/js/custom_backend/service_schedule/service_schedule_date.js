document.addEventListener("DOMContentLoaded", function () {
    const dateInput = document.querySelector(
        '.service-schedule-control[type="date"][name="date"]',
    );

    const modal = document.getElementById("scheduleOffdayModal");

    if (!dateInput || !modal) return;

    const message = modal.querySelector("#scheduleOffdayMessage");
    const closeButtons = modal.querySelectorAll("[data-offday-close]");

    function isFriday(value) {
        if (!value) return false;

        const [year, month, day] = value.split("-").map(Number);

        return new Date(year, month - 1, day).getDay() === 5;
    }

    function openModal() {
        if (message) {
            message.textContent =
                "Friday is a weekly off day for service schedules. Please select another date.";
        }

        modal.classList.add("show");
        modal.setAttribute("aria-hidden", "false");
        document.body.classList.add("schedule-modal-open");
    }

    function closeModal() {
        modal.classList.remove("show");
        modal.setAttribute("aria-hidden", "true");
        document.body.classList.remove("schedule-modal-open");

        dateInput.focus();
    }

    dateInput.addEventListener("change", function () {
        if (!isFriday(this.value)) return;

        this.value = "";
        openModal();
    });

    closeButtons.forEach(function (button) {
        button.addEventListener("click", closeModal);
    });

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape" && modal.classList.contains("show")) {
            closeModal();
        }
    });
});
