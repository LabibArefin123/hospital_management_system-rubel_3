/* =========================================================
   APPOINTMENT EDIT - PATIENT SELECTION
========================================================= */

function initAppointmentPatient(elements) {
    "use strict";

    const { patientSelect, nameInput, emailInput, phoneInput, summaryPatient } =
        elements;

    /*
    |--------------------------------------------------------------------------
    | Update Patient
    |--------------------------------------------------------------------------
    */

    function updatePatient() {
        const option = patientSelect.selectedOptions[0];

        if (!option || !option.value) {
            updatePatientSummary();
            return;
        }

        if (
            option.dataset.patientType === "user" ||
            option.dataset.patientType === "guest"
        ) {
            nameInput.value = option.dataset.name || "";

            if (emailInput) {
                emailInput.value = option.dataset.email || "";
            }

            if (phoneInput) {
                phoneInput.value = option.dataset.phone || "";
            }
        }

        updatePatientSummary();
    }

    /*
    |--------------------------------------------------------------------------
    | Patient Summary
    |--------------------------------------------------------------------------
    */

    function updatePatientSummary() {
        if (summaryPatient) {
            summaryPatient.textContent =
                nameInput.value.trim() || "Not selected";
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Event Listeners
    |--------------------------------------------------------------------------
    */

    function init() {
        patientSelect.addEventListener("change", updatePatient);

        nameInput.addEventListener("input", updatePatientSummary);
    }

    return {
        init,
        updatePatient,
        updatePatientSummary,
    };
}
