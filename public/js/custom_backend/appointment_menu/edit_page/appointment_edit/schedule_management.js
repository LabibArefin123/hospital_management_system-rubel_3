/* =========================================================
   APPOINTMENT EDIT - SCHEDULE MANAGEMENT
========================================================= */

function initAppointmentSchedule(elements, providerModule) {
    "use strict";

    const { doctorSelect, serviceSelect, scheduleSelect } = elements;

    let updateSummary = function () {};

    /*
    |--------------------------------------------------------------------------
    | Schedule Filtering
    |--------------------------------------------------------------------------
    */

    function filterSchedules() {
        const type = providerModule.getType();

        const provider = providerModule.getProvider();

        const providerId = provider?.value || "";

        Array.from(scheduleSelect.options).forEach(function (option, index) {
            if (index === 0) {
                option.hidden = false;
                option.disabled = false;
                return;
            }

            const isAvailable =
                option.dataset.type === type &&
                option.dataset.itemId === providerId;

            option.hidden = !isAvailable;
            option.disabled = !isAvailable;
        });

        const selectedOption = scheduleSelect.selectedOptions[0];

        if (
            selectedOption &&
            selectedOption.value &&
            (selectedOption.hidden || selectedOption.disabled)
        ) {
            scheduleSelect.value = "";
        }

        updateSummary();
    }

    /*
    |--------------------------------------------------------------------------
    | Set Summary Callback
    |--------------------------------------------------------------------------
    */

    function setUpdateSummary(callback) {
        updateSummary = callback;
    }

    /*
    |--------------------------------------------------------------------------
    | Event Listeners
    |--------------------------------------------------------------------------
    */

    function init() {
        doctorSelect.addEventListener("change", filterSchedules);

        serviceSelect.addEventListener("change", filterSchedules);

        scheduleSelect.addEventListener("change", updateSummary);
    }

    return {
        init,
        filterSchedules,
        setUpdateSummary,
    };
}
