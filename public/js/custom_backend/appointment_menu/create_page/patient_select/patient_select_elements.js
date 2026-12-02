(function () {
    function getElements() {
        const wrapper = document.getElementById("appointmentPatientSelect");

        if (!wrapper) return null;

        const elements = {
            wrapper,
            select: document.getElementById("patient_id"),
            trigger: document.getElementById("appointmentPatientTrigger"),
            dropdown: document.getElementById("appointmentPatientDropdown"),
            search: document.getElementById("appointmentPatientSearch"),
            optionsContainer: document.getElementById(
                "appointmentPatientOptions",
            ),
            avatar: document.getElementById("appointmentPatientAvatar"),
            patientName: document.getElementById("appointmentPatientName"),
            patientContact: document.getElementById(
                "appointmentPatientContact",
            ),
        };

        const requiredElements = Object.values(elements);

        if (requiredElements.some((element) => !element)) {
            return null;
        }

        return elements;
    }

    window.appointmentPatientElements = {
        get: getElements,
    };
})();
