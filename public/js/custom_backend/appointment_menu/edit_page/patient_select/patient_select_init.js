document.addEventListener("DOMContentLoaded", function () {
    "use strict";

    if (
        !window.appointmentPatientEditElements ||
        !window.appointmentPatientEditConfig ||
        !window.appointmentPatientEditMethods
    ) {
        console.error("Appointment patient selector dependencies are missing.");
        return;
    }

    const elements = window.appointmentPatientEditElements.get();

    if (!elements) return;

    const config = window.appointmentPatientEditConfig.create(elements);
    const methods = window.appointmentPatientEditMethods.create(config);
    const state = window.appointmentPatientEditConfig.createState(methods);

    window.appointmentPatientEditSelect = {
        config,
        state,
    };

    methods.updateSelectedPatient();
    methods.renderPatients();

    document.dispatchEvent(
        new CustomEvent("appointmentPatientEditSelectReady"),
    );
});
