document.addEventListener("appointmentPatientEditSelectReady", function () {
    const selector = window.appointmentPatientEditSelect;

    if (!selector) return;

    const { state } = selector;

    window.appointmentPatientEditDropdown = {
        open: state.openDropdown,
        close: state.closeDropdown,
        toggle: state.toggleDropdown,
    };
});
