document.addEventListener("appointmentPatientEditSelectReady", function () {
    const selector = window.appointmentPatientEditSelect;

    if (!selector) return;

    const { state } = selector;

    window.appointmentPatientEditOptions = {
        render: state.renderPatients,
        create: state.createPatientOption,
        getContact: state.getPatientContact,
        getType: state.getPatientType,
        createAvatar: state.createAvatar,
    };
});
