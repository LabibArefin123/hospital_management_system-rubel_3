(function () {
    function createConfig(elements) {
        return {
            ...elements,

            defaultAvatar: elements.avatar.src,

            placeholderName: "Choose a patient account",

            placeholderContact: "Search by patient name, email or phone",
        };
    }

    function createState(methods) {
        return {
            getPatientOptions: methods.getPatientOptions,
            closeDropdown: methods.closeDropdown,
            openDropdown: methods.openDropdown,
            toggleDropdown: methods.toggleDropdown,
            updateSelectedPatient: methods.updateSelectedPatient,
            createPatientOption: methods.createPatientOption,
            renderOptions: methods.renderOptions,
        };
    }

    window.appointmentPatientConfig = {
        create: createConfig,
        createState,
    };
})();
