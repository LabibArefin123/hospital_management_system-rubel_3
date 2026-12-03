document.addEventListener("DOMContentLoaded", function () {
    "use strict";

    const form = document.getElementById("appointmentEditForm");

    if (!form) return;

    const patientSelect = document.getElementById("patient_id");

    const nameInput = document.getElementById("name");
    const emailInput = document.getElementById("email");
    const phoneInput = document.getElementById("phone");

    const typeInputs = document.querySelectorAll('input[name="type"]');

    const doctorSelect = document.getElementById("doctor_id");
    const serviceSelect = document.getElementById("service_id");
    const scheduleSelect = document.getElementById("schedule_id");

    const doctorWrapper = document.getElementById("doctorSelectWrapper");
    const serviceWrapper = document.getElementById("serviceSelectWrapper");

    const summaryPatient = document.getElementById("summaryPatient");
    const summaryType = document.getElementById("summaryType");
    const summaryProvider = document.getElementById("summaryProvider");
    const summarySchedule = document.getElementById("summarySchedule");
    const summaryAmount = document.getElementById("summaryAmount");

    if (
        !patientSelect ||
        !nameInput ||
        !doctorSelect ||
        !serviceSelect ||
        !scheduleSelect
    ) {
        console.error("Appointment edit: Required form elements are missing.");
        return;
    }

    /*
    |--------------------------------------------------------------------------
    | Patient Selection
    |--------------------------------------------------------------------------
    */

    function updatePatient() {
        const option = patientSelect.selectedOptions[0];

        if (!option || !option.value) {
            updatePatientSummary();
            return;
        }

        if (
            option.dataset.patientType === "user" ||
            option.dataset.patientType === "guest"
        ) {
            nameInput.value = option.dataset.name || "";

            if (emailInput) {
                emailInput.value = option.dataset.email || "";
            }

            if (phoneInput) {
                phoneInput.value = option.dataset.phone || "";
            }
        }

        updatePatientSummary();
    }

    function updatePatientSummary() {
        if (summaryPatient) {
            summaryPatient.textContent =
                nameInput.value.trim() || "Not selected";
        }
    }

    patientSelect.addEventListener("change", updatePatient);
    nameInput.addEventListener("input", updatePatientSummary);

    /*
    |--------------------------------------------------------------------------
    | Appointment Type
    |--------------------------------------------------------------------------
    */

    function getType() {
        return (
            document.querySelector('input[name="type"]:checked')?.value || ""
        );
    }

    function getProvider() {
        return getType() === "doctor" ? doctorSelect : serviceSelect;
    }

    function updateProviderFields() {
        const type = getType();

        if (doctorWrapper) {
            doctorWrapper.style.display = type === "doctor" ? "" : "none";
        }

        if (serviceWrapper) {
            serviceWrapper.style.display = type === "service" ? "" : "none";
        }

        doctorSelect.disabled = type !== "doctor";
        serviceSelect.disabled = type !== "service";

        doctorSelect.required = type === "doctor";
        serviceSelect.required = type === "service";

        filterSchedules();
    }

    /*
    |--------------------------------------------------------------------------
    | Schedule Filtering
    |--------------------------------------------------------------------------
    */

    function filterSchedules() {
        const type = getType();
        const provider = getProvider();
        const providerId = provider?.value || "";

        Array.from(scheduleSelect.options).forEach(function (option, index) {
            if (index === 0) {
                option.hidden = false;
                option.disabled = false;
                return;
            }

            const isAvailable =
                option.dataset.type === type &&
                option.dataset.itemId === providerId;

            option.hidden = !isAvailable;
            option.disabled = !isAvailable;
        });

        const selectedOption = scheduleSelect.selectedOptions[0];

        if (
            selectedOption &&
            selectedOption.value &&
            (selectedOption.hidden || selectedOption.disabled)
        ) {
            scheduleSelect.value = "";
        }

        updateSummary();
    }

    /*
    |--------------------------------------------------------------------------
    | Date / Time Formatting
    |--------------------------------------------------------------------------
    */

    function formatDate(value) {
        if (!value) return "";

        const date = new Date(value + "T00:00:00");

        if (Number.isNaN(date.getTime())) {
            return value;
        }

        return new Intl.DateTimeFormat("en-GB", {
            day: "2-digit",
            month: "short",
            year: "numeric",
        }).format(date);
    }

    function formatTime(value) {
        if (!value) return "";

        const [hour, minute] = value.split(":");
        let hours = parseInt(hour, 10);

        if (Number.isNaN(hours)) return value;

        const period = hours >= 12 ? "PM" : "AM";

        hours = hours % 12 || 12;

        return `${String(hours).padStart(2, "0")}:${minute} ${period}`;
    }

    /*
    |--------------------------------------------------------------------------
    | Appointment Summary
    |--------------------------------------------------------------------------
    */

    function updateSummary() {
        const type = getType();
        const provider = getProvider();
        const providerOption = provider?.selectedOptions[0];

        if (summaryType) {
            summaryType.textContent =
                type === "doctor"
                    ? "Doctor Consultation"
                    : type === "service"
                      ? "Healthcare Service"
                      : "Not selected";
        }

        if (summaryProvider) {
            summaryProvider.textContent = providerOption?.value
                ? providerOption.textContent.trim()
                : "Not selected";
        }

        if (summarySchedule) {
            const option = scheduleSelect.selectedOptions[0];

            if (option?.value) {
                const date = formatDate(option.dataset.date);
                const time = formatTime(option.dataset.time);

                summarySchedule.textContent =
                    [date, time].filter(Boolean).join(" · ") || "Not selected";
            } else {
                summarySchedule.textContent = "Not selected";
            }
        }

        if (summaryAmount) {
            const fee = parseFloat(providerOption?.dataset.fee || 0);

            summaryAmount.textContent =
                "৳ " +
                fee.toLocaleString("en-BD", {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2,
                });
        }

        updatePatientSummary();
    }

    /*
    |--------------------------------------------------------------------------
    | Event Listeners
    |--------------------------------------------------------------------------
    */

    typeInputs.forEach(function (input) {
        input.addEventListener("change", updateProviderFields);
    });

    doctorSelect.addEventListener("change", filterSchedules);
    serviceSelect.addEventListener("change", filterSchedules);
    scheduleSelect.addEventListener("change", updateSummary);

    /*
    |--------------------------------------------------------------------------
    | Form Validation
    |--------------------------------------------------------------------------
    */

    form.addEventListener("submit", function (event) {
        const patientValue = patientSelect.value;
        const provider = getProvider();

        const validPatient = /^(user|appointment):\d+$/.test(patientValue);

        if (!validPatient) {
            event.preventDefault();
            alert("Please select a registered patient or guest patient.");
            return;
        }

        if (!getType()) {
            event.preventDefault();
            alert("Please select an appointment type.");
            return;
        }

        if (!provider?.value) {
            event.preventDefault();
            alert("Please select a doctor or healthcare service.");
            return;
        }

        if (!scheduleSelect.value) {
            event.preventDefault();
            alert("Please select an available schedule.");
            return;
        }
    });

    /*
    |--------------------------------------------------------------------------
    | Initial Setup
    |--------------------------------------------------------------------------
    */

    updatePatient();
    updateProviderFields();
    updateSummary();
});
