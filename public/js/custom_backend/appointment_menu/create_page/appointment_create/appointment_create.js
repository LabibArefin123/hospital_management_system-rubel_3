document.addEventListener("DOMContentLoaded", function () {
    "use strict";

    const form = document.getElementById("appointmentCreateForm");

    if (!form) return;

    const patientSelect = document.getElementById("patient_id");
    const doctorSelect = document.getElementById("doctor_id");
    const serviceSelect = document.getElementById("service_id");
    const scheduleSelect = document.getElementById("schedule_id");

    const doctorWrapper = document.getElementById("doctorSelectWrapper");
    const serviceWrapper = document.getElementById("serviceSelectWrapper");

    const typeInputs = document.querySelectorAll('input[name="type"]');

    if (!patientSelect || !doctorSelect || !serviceSelect || !scheduleSelect) {
        return;
    }

    if (!window.AppointmentCreateSchedule || !window.AppointmentCreateSummary) {
        console.error("Appointment create JS modules are missing.");
        return;
    }

    function getType() {
        return (
            document.querySelector('input[name="type"]:checked')?.value ||
            "doctor"
        );
    }

    function getProviderSelect() {
        return getType() === "doctor" ? doctorSelect : serviceSelect;
    }

    const summary = window.AppointmentCreateSummary({
        patientSelect,
        scheduleSelect,
        getType,
        getProviderSelect,
    });

    const schedule = window.AppointmentCreateSchedule({
        scheduleSelect,
        getType,
        getProviderSelect,
        updateSummary: summary.update,
    });

    function updateType() {
        const type = getType();

        if (doctorWrapper) {
            doctorWrapper.style.display = type === "doctor" ? "block" : "none";
        }

        if (serviceWrapper) {
            serviceWrapper.style.display =
                type === "service" ? "block" : "none";
        }

        doctorSelect.required = type === "doctor";
        serviceSelect.required = type === "service";

        doctorSelect.disabled = type !== "doctor";
        serviceSelect.disabled = type !== "service";

        if (type === "doctor") {
            serviceSelect.value = "";
        } else {
            doctorSelect.value = "";
        }

        schedule.filter();
        summary.update();
    }

    typeInputs.forEach((input) => {
        input.addEventListener("change", updateType);
    });

    patientSelect.addEventListener("change", summary.update);

    doctorSelect.addEventListener("change", schedule.filter);

    serviceSelect.addEventListener("change", schedule.filter);

    scheduleSelect.addEventListener("change", summary.update);

    form.addEventListener("submit", function (event) {
        // 1. Validate patient
        if (!patientSelect.value) {
            event.preventDefault();

            const patientTrigger = document.getElementById(
                "appointmentPatientTrigger",
            );

            if (patientTrigger) {
                patientTrigger.focus();
            } else {
                patientSelect.focus();
            }

            alert("Please select a patient account.");
            return;
        }

        // 2. Validate doctor or service
        const provider = getProviderSelect();

        if (!provider.value) {
            event.preventDefault();
            provider.focus();

            alert("Please select a doctor or healthcare service.");
            return;
        }

        // 3. Validate schedule
        if (!schedule.isValid(provider.value, getType())) {
            event.preventDefault();
            scheduleSelect.focus();

            alert("Please select a valid schedule for the selected provider.");
            return;
        }
    });

    updateType();
});
