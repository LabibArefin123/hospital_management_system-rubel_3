document.addEventListener("appointmentPatientEditSelectReady", function () {
    const selector = window.appointmentPatientEditSelect;

    if (!selector) return;

    const { state } = selector;

    window.appointmentPatientEditDisplay = {
        update: state.updateSelectedPatient,
    };
});
