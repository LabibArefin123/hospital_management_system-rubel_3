document.addEventListener("DOMContentLoaded", function () {
    "use strict";

    if (
        !window.appointmentPatientElements ||
        !window.appointmentPatientConfig ||
        !window.appointmentPatientMethods
    ) {
        console.error("Patient Select: Required JS dependencies are missing.");
        return;
    }

    const elements = window.appointmentPatientElements.get();

    if (!elements) {
        console.error(
            "Patient Select: Required Blade elements were not found.",
        );
        return;
    }

    const config = window.appointmentPatientConfig.create(elements);

    const methods = window.appointmentPatientMethods.create(config);

    const state = window.appointmentPatientConfig.createState(methods);

    window.appointmentPatientSelect = {
        config,
        state,
    };

    methods.updateSelectedPatient();
    methods.renderOptions();

    // Notify dropdown, display, options and event modules.
    document.dispatchEvent(new CustomEvent("appointmentPatientSelectReady"));
});
