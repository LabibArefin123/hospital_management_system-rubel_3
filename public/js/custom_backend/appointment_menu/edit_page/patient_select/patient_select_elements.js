(function () {
    "use strict";

    function getElements() {
        const wrapper = document.getElementById("appointmentPatientSelect");

        if (!wrapper) return null;

        const elements = {
            wrapper: wrapper,
            select: document.getElementById("patient_id"),
            trigger: document.getElementById("appointmentPatientTrigger"),
            dropdown: document.getElementById("appointmentPatientDropdown"),
            search: document.getElementById("appointmentPatientSearch"),
            optionsContainer: document.getElementById(
                "appointmentPatientOptions",
            ),
            selectedName: document.getElementById("appointmentPatientName"),
            selectedContact: document.getElementById(
                "appointmentPatientContact",
            ),
            selectedAvatar: document.getElementById("appointmentPatientAvatar"),
        };

        if (Object.values(elements).some((element) => !element)) {
            console.error(
                "Appointment patient selector: Missing Blade elements.",
            );
            return null;
        }

        return elements;
    }

    window.appointmentPatientEditElements = {
        get: getElements,
    };
})();
