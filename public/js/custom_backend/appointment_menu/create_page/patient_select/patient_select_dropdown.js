document.addEventListener("appointmentPatientSelectReady", function () {
    const selector = window.appointmentPatientSelect;

    if (!selector) return;

    const { state } = selector;

    window.appointmentPatientDropdown = {
        open: state.openDropdown,
        close: state.closeDropdown,
        toggle: state.toggleDropdown,
    };
});
