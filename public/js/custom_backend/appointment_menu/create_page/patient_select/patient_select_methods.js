(function () {
    function createMethods(config) {
        const helpers = window.appointmentPatientHelpers.create(config);

        const renderer = window.appointmentPatientRenderer.create({
            ...config,
            setImageFallback: helpers.setImageFallback,
            updateSelectedPatient: helpers.updateSelectedPatient,
            closeDropdown: () => dropdown.closeDropdown(),
        });

        const search = window.appointmentPatientSearch.create({
            ...config,
            getPatientOptions: helpers.getPatientOptions,
            renderGroup: renderer.renderGroup,
            renderEmptyState: renderer.renderEmptyState,
        });

        const dropdown = window.appointmentPatientDropdown.create({
            ...config,
            renderOptions: search.renderOptions,
        });

        return {
            getPatientOptions: helpers.getPatientOptions,
            closeDropdown: dropdown.closeDropdown,
            openDropdown: dropdown.openDropdown,
            toggleDropdown: dropdown.toggleDropdown,
            updateSelectedPatient: helpers.updateSelectedPatient,
            createPatientOption: renderer.createPatientOption,
            renderOptions: search.renderOptions,
        };
    }

    window.appointmentPatientMethods = {
        create: createMethods,
    };
})();
