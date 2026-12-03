/* =========================================================
   APPOINTMENT EDIT - PROVIDER SELECTION
========================================================= */

function initAppointmentProvider(elements) {
    "use strict";

    const {
        typeInputs,
        doctorSelect,
        serviceSelect,
        doctorWrapper,
        serviceWrapper,
    } = elements;

    let filterSchedules = function () {};

    /*
    |--------------------------------------------------------------------------
    | Appointment Type
    |--------------------------------------------------------------------------
    */

    function getType() {
        return (
            document.querySelector('input[name="type"]:checked')?.value || ""
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Get Provider
    |--------------------------------------------------------------------------
    */

    function getProvider() {
        return getType() === "doctor" ? doctorSelect : serviceSelect;
    }

    /*
    |--------------------------------------------------------------------------
    | Update Provider Fields
    |--------------------------------------------------------------------------
    */

    function updateProviderFields() {
        const type = getType();

        if (doctorWrapper) {
            doctorWrapper.style.display = type === "doctor" ? "" : "none";
        }

        if (serviceWrapper) {
            serviceWrapper.style.display = type === "service" ? "" : "none";
        }

        doctorSelect.disabled = type !== "doctor";
        serviceSelect.disabled = type !== "service";

        doctorSelect.required = type === "doctor";
        serviceSelect.required = type === "service";

        filterSchedules();
    }

    /*
    |--------------------------------------------------------------------------
    | Set Schedule Filter Callback
    |--------------------------------------------------------------------------
    */

    function setFilterSchedules(callback) {
        filterSchedules = callback;
    }

    /*
    |--------------------------------------------------------------------------
    | Event Listeners
    |--------------------------------------------------------------------------
    */

    function init() {
        typeInputs.forEach(function (input) {
            input.addEventListener("change", updateProviderFields);
        });
    }

    return {
        init,
        getType,
        getProvider,
        updateProviderFields,
        setFilterSchedules,
    };
}
