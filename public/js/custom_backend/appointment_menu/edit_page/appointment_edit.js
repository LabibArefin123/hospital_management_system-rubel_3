/* =========================================================
   APPOINTMENT EDIT - MAIN LOADER
========================================================= */

document.addEventListener("DOMContentLoaded", function () {
    "use strict";

    const form = document.getElementById("appointmentEditForm");

    if (!form) return;

    const patientSelect = document.getElementById("patient_id");
    const nameInput = document.getElementById("name");
    const emailInput = document.getElementById("email");
    const phoneInput = document.getElementById("phone");

    const typeInputs = document.querySelectorAll('input[name="type"]');

    const doctorSelect = document.getElementById("doctor_id");
    const serviceSelect = document.getElementById("service_id");
    const scheduleSelect = document.getElementById("schedule_id");

    const doctorWrapper = document.getElementById("doctorSelectWrapper");
    const serviceWrapper = document.getElementById("serviceSelectWrapper");

    const summaryPatient = document.getElementById("summaryPatient");
    const summaryType = document.getElementById("summaryType");
    const summaryProvider = document.getElementById("summaryProvider");
    const summarySchedule = document.getElementById("summarySchedule");
    const summaryAmount = document.getElementById("summaryAmount");

    if (
        !patientSelect ||
        !nameInput ||
        !doctorSelect ||
        !serviceSelect ||
        !scheduleSelect
    ) {
        console.error("Appointment edit: Required form elements are missing.");
        return;
    }

    /*
    |--------------------------------------------------------------------------
    | Shared Appointment Elements
    |--------------------------------------------------------------------------
    */

    const appointment = {
        form,
        patientSelect,
        nameInput,
        emailInput,
        phoneInput,
        typeInputs,
        doctorSelect,
        serviceSelect,
        scheduleSelect,
        doctorWrapper,
        serviceWrapper,
        summaryPatient,
        summaryType,
        summaryProvider,
        summarySchedule,
        summaryAmount,
    };

    /*
    |--------------------------------------------------------------------------
    | Initialize Modules
    |--------------------------------------------------------------------------
    */

    const patientModule = initAppointmentPatient(appointment);

    const providerModule = initAppointmentProvider(appointment);

    const scheduleModule = initAppointmentSchedule(appointment, providerModule);

    const summaryModule = initAppointmentSummary(appointment, providerModule);

    /*
    |--------------------------------------------------------------------------
    | Connect Modules
    |--------------------------------------------------------------------------
    */

    providerModule.setFilterSchedules(scheduleModule.filterSchedules);

    scheduleModule.setUpdateSummary(summaryModule.updateSummary);

    patientModule.init();

    providerModule.init();

    scheduleModule.init();

    summaryModule.init();

    /*
    |--------------------------------------------------------------------------
    | Form Validation
    |--------------------------------------------------------------------------
    */

    form.addEventListener("submit", function (event) {
        const patientValue = patientSelect.value;
        const provider = providerModule.getProvider();

        const validPatient = /^(user|appointment):\d+$/.test(patientValue);

        if (!validPatient) {
            event.preventDefault();
            alert("Please select a registered patient or guest patient.");
            return;
        }

        if (!providerModule.getType()) {
            event.preventDefault();
            alert("Please select an appointment type.");
            return;
        }

        if (!provider?.value) {
            event.preventDefault();
            alert("Please select a doctor or healthcare service.");
            return;
        }

        if (!scheduleSelect.value) {
            event.preventDefault();
            alert("Please select an available schedule.");
            return;
        }
    });

    /*
    |--------------------------------------------------------------------------
    | Initial Setup
    |--------------------------------------------------------------------------
    */

    patientModule.updatePatient();

    providerModule.updateProviderFields();

    summaryModule.updateSummary();
});
