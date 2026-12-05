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

        function copyOptionData(option, button, fields) {
            fields.forEach(function (field) {
                if (option.dataset[field] !== undefined) {
                    button.dataset[field] = option.dataset[field];
                } else {
                    delete button.dataset[field];
                }
            });
        }

        function updateDoctorButton() {
            const option = doctorSelect.options[doctorSelect.selectedIndex];

            if (!option || !option.value) {
                doctorButton.hidden = true;
                return;
            }

            copyOptionData(option, doctorButton, [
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
            ]);

            doctorButton.hidden = false;
        }

        function updateServiceButton() {
            const option = serviceSelect.options[serviceSelect.selectedIndex];

            if (!option || !option.value) {
                serviceButton.hidden = true;
                return;
            }

            copyOptionData(option, serviceButton, [
                "title",
                "price",
                "image",
                "defaultImage",
                "description",
                "instructions",
            ]);

            serviceButton.hidden = false;
        }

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

        doctorSelect.addEventListener("change", updateDoctorButton);

        serviceSelect.addEventListener("change", updateServiceButton);

        typeInputs.forEach(function (input) {
            input.addEventListener("change", updateProviderType);
        });

        // Initialize using the appointment's existing type/provider.
        updateProviderType();
    });
})();
