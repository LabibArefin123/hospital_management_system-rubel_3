document.addEventListener("appointmentPatientEditSelectReady", function () {
    "use strict";

    const selector = window.appointmentPatientEditSelect;

    if (!selector) return;

    const { config, state } = selector;
    const { wrapper, select, trigger, search } = config;

    trigger.addEventListener("click", function () {
        state.toggleDropdown();
    });

    search.addEventListener("input", function () {
        state.renderPatients(search.value);
    });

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
    });
});
