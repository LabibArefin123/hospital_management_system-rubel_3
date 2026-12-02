document.addEventListener("appointmentPatientSelectReady", function () {
    const selector = window.appointmentPatientSelect;

    if (!selector) return;

    const { state } = selector;

    window.appointmentPatientDisplay = {
        update: state.updateSelectedPatient,
    };
});
