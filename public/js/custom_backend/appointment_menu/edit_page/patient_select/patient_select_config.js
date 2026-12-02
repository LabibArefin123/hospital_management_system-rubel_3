(function () {
    function createConfig(elements) {
        return {
            ...elements,

            defaultImage: "{{ asset('uploads/images/default.jpg') }}",

            placeholderName: "Select a patient",

            placeholderContact: "Search by name, email or phone",

            patientLimit: 6,
        };
    }

    function createState(methods) {
        return {
            getPatientContact: methods.getPatientContact,
            getPatientType: methods.getPatientType,
            createAvatar: methods.createAvatar,
            updateSelectedPatient: methods.updateSelectedPatient,
            createPatientOption: methods.createPatientOption,
            renderPatients: methods.renderPatients,
            openDropdown: methods.openDropdown,
            closeDropdown: methods.closeDropdown,
            toggleDropdown: methods.toggleDropdown,
        };
    }

    window.appointmentPatientEditConfig = {
        create: createConfig,
        createState,
    };
})();
