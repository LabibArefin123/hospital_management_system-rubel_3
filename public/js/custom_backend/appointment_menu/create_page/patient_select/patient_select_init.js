document.addEventListener("DOMContentLoaded", function () {
    const elements = window.appointmentPatientElements.get();

    if (!elements) return;

    const config = window.appointmentPatientConfig.create(elements);

    const methods = window.appointmentPatientMethods.create(config);

    const state = window.appointmentPatientConfig.createState(methods);

    window.appointmentPatientSelect = {
        config,
        state,
    };

    methods.updateSelectedPatient();
    methods.renderOptions();

    document.dispatchEvent(new CustomEvent("appointmentPatientSelectReady"));
});
