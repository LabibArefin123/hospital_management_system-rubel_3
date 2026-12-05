(function () {
    "use strict";

    document.addEventListener("DOMContentLoaded", function () {
        const typeInputs = document.querySelectorAll('input[name="type"]');

        const doctorWrapper = document.getElementById("doctorSelectWrapper");
        const serviceWrapper = document.getElementById("serviceSelectWrapper");

        const doctorSelect = document.getElementById("doctor_id");
        const serviceSelect = document.getElementById("service_id");

        const doctorButton = document.getElementById("viewDoctorButton");
        const serviceButton = document.getElementById("viewServiceButton");

        if (
            !doctorWrapper ||
            !serviceWrapper ||
            !doctorSelect ||
            !serviceSelect ||
            !doctorButton ||
            !serviceButton
        ) {
            return;
        }

        /* =====================================================
           DOCTOR MODAL DATA
        ===================================================== */

        function updateDoctorButton() {
            const option = doctorSelect.options[doctorSelect.selectedIndex];

            if (!option || !option.value) {
                doctorButton.hidden = true;
                return;
            }

            const fields = [
                "name",
                "email",
                "speciality",
                "image",
                "defaultImage",
                "experience",
                "patients",
                "successRate",
                "fee",
                "qualification",
                "location",
                "availability",
                "about",
            ];

            fields.forEach(function (field) {
                if (option.dataset[field] !== undefined) {
                    doctorButton.dataset[field] = option.dataset[field];
                } else {
                    delete doctorButton.dataset[field];
                }
            });

            doctorButton.hidden = false;
        }

        /* =====================================================
           SERVICE MODAL DATA
        ===================================================== */

        function updateServiceButton() {
            const option = serviceSelect.options[serviceSelect.selectedIndex];

            if (!option || !option.value) {
                serviceButton.hidden = true;
                return;
            }

            const fields = [
                "title",
                "price",
                "image",
                "defaultImage",
                "description",
                "instructions",
            ];

            fields.forEach(function (field) {
                if (option.dataset[field] !== undefined) {
                    serviceButton.dataset[field] = option.dataset[field];
                } else {
                    delete serviceButton.dataset[field];
                }
            });

            serviceButton.hidden = false;
        }

        /* =====================================================
           APPOINTMENT TYPE
        ===================================================== */

        function updateProviderType() {
            const selectedType =
                document.querySelector('input[name="type"]:checked')?.value ||
                "doctor";

            const isDoctor = selectedType === "doctor";

            doctorWrapper.hidden = !isDoctor;
            serviceWrapper.hidden = isDoctor;

            doctorSelect.disabled = !isDoctor;
            serviceSelect.disabled = isDoctor;

            doctorSelect.required = isDoctor;
            serviceSelect.required = !isDoctor;

            if (isDoctor) {
                serviceButton.hidden = true;
                updateDoctorButton();
            } else {
                doctorButton.hidden = true;
                updateServiceButton();
            }
        }

        /* =====================================================
           EVENT LISTENERS
        ===================================================== */

        doctorSelect.addEventListener("change", updateDoctorButton);
        serviceSelect.addEventListener("change", updateServiceButton);

        typeInputs.forEach(function (input) {
            input.addEventListener("change", updateProviderType);
        });

        /* =====================================================
           INITIALIZE
        ===================================================== */

        updateProviderType();
    });
})();
