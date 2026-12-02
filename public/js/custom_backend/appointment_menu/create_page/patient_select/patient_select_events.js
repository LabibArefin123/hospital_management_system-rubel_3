document.addEventListener("appointmentPatientSelectReady", function () {
    const selector = window.appointmentPatientSelect;

    if (!selector) return;

    const { config, state } = selector;

    const { wrapper, select, trigger, search } = config;

    trigger.addEventListener("click", state.toggleDropdown);

    search.addEventListener("input", state.renderOptions);

    document.addEventListener("click", function (event) {
        if (!wrapper.contains(event.target)) {
            state.closeDropdown();
        }
    });

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape" && wrapper.classList.contains("is-open")) {
            state.closeDropdown();
            trigger.focus();
        }
    });

    select.addEventListener("change", function () {
        state.updateSelectedPatient();
        state.renderOptions();
    });
});
