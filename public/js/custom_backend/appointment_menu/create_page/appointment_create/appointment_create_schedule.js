(function () {
    "use strict";

    window.AppointmentCreateSchedule = function ({
        scheduleSelect,
        getType,
        getProviderSelect,
        updateSummary,
    }) {
        const scheduleOptions = Array.from(scheduleSelect.options)
            .filter((option) => option.value !== "")
            .map((option) => option.cloneNode(true));

        function filter() {
            const type = getType();
            const providerId = getProviderSelect().value;
            const previousSchedule = scheduleSelect.value;

            const matchingSchedules = scheduleOptions.filter((option) => {
                return (
                    option.dataset.type === type &&
                    option.dataset.itemId === providerId &&
                    providerId !== ""
                );
            });

            scheduleSelect.replaceChildren();

            const placeholder = document.createElement("option");
            placeholder.value = "";

            if (!providerId) {
                placeholder.textContent = "Select a provider first";
            } else if (!matchingSchedules.length) {
                placeholder.textContent = "No available schedules";
            } else {
                placeholder.textContent = "Choose an available schedule";
            }

            scheduleSelect.appendChild(placeholder);

            matchingSchedules.forEach((option) => {
                scheduleSelect.appendChild(option.cloneNode(true));
            });

            scheduleSelect.disabled =
                !providerId || matchingSchedules.length === 0;

            if (previousSchedule && !scheduleSelect.disabled) {
                const stillAvailable = Array.from(scheduleSelect.options).some(
                    (option) => option.value === previousSchedule,
                );

                if (stillAvailable) {
                    scheduleSelect.value = previousSchedule;
                }
            }

            updateSummary();
        }

        function isValid(providerId, type) {
            const selected = scheduleSelect.selectedOptions[0];

            return Boolean(
                selected &&
                selected.value &&
                !scheduleSelect.disabled &&
                selected.dataset.type === type &&
                selected.dataset.itemId === providerId,
            );
        }

        return {
            filter,
            isValid,
        };
    };
})();
