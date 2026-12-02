document.addEventListener("appointmentPatientSelectReady", function () {
    const selector = window.appointmentPatientSelect;

    if (!selector) return;

    const { state } = selector;

    window.appointmentPatientOptions = {
        getAll: state.getPatientOptions,
        create: state.createPatientOption,
        render: state.renderOptions,
    };
});
