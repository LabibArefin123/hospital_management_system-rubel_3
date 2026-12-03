document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("appointmentCreateForm");

    if (!form) return;

    const patientSelect = document.getElementById("patient_id");
    const nameInput = document.getElementById("name");
    const phoneInput = document.getElementById("phone");
    const emailInput = document.getElementById("email");
    const ageInput = document.getElementById("age");
    const genderSelect = document.getElementById("gender");

    const doctorSelect = document.getElementById("doctor_id");
    const serviceSelect = document.getElementById("service_id");
    const scheduleSelect = document.getElementById("schedule_id");

    const doctorWrapper = document.getElementById("doctorSelectWrapper");
    const serviceWrapper = document.getElementById("serviceSelectWrapper");

    const summaryPatient = document.getElementById("summaryPatient");
    const summaryType = document.getElementById("summaryType");
    const summaryProvider = document.getElementById("summaryProvider");
    const summarySchedule = document.getElementById("summarySchedule");
    const summaryFee = document.getElementById("summaryFee");

    const typeInputs = document.querySelectorAll('input[name="type"]');

    function getType() {
        return (
            document.querySelector('input[name="type"]:checked')?.value ||
            "doctor"
        );
    }

    function getProviderSelect() {
        return getType() === "doctor" ? doctorSelect : serviceSelect;
    }

    function fillPatientDetails() {
        const option = patientSelect.selectedOptions[0];

        if (!option || !option.value) {
            updateSummary();
            return;
        }

        if (nameInput) {
            nameInput.value = option.dataset.name || "";
        }

        if (phoneInput) {
            phoneInput.value = option.dataset.phone || "";
        }

        if (emailInput) {
            emailInput.value = option.dataset.email || "";
        }

        if (ageInput && option.dataset.age) {
            ageInput.value = option.dataset.age;
        }

        if (genderSelect && option.dataset.gender) {
            genderSelect.value = option.dataset.gender;
        }

        updateSummary();
    }

    function updateType() {
        const type = getType();

        doctorWrapper.style.display = type === "doctor" ? "block" : "none";

        serviceWrapper.style.display = type === "service" ? "block" : "none";

        doctorSelect.required = type === "doctor";
        serviceSelect.required = type === "service";

        doctorSelect.disabled = type !== "doctor";
        serviceSelect.disabled = type !== "service";

        if (type !== "doctor") doctorSelect.value = "";
        if (type !== "service") serviceSelect.value = "";

        filterSchedules();
        updateSummary();
    }

    function filterSchedules() {
        const type = getType();
        const provider = getProviderSelect();
        const providerId = provider.value;

        let availableCount = 0;

        Array.from(scheduleSelect.options).forEach(function (option, index) {
            if (index === 0) {
                option.hidden = false;
                return;
            }

            const matches =
                option.dataset.type === type &&
                option.dataset.itemId === providerId &&
                providerId !== "";

            option.hidden = !matches;

            if (matches) availableCount++;
        });

        const selectedOption = scheduleSelect.selectedOptions[0];

        if (selectedOption && selectedOption.value && selectedOption.hidden) {
            scheduleSelect.value = "";
        }

        scheduleSelect.disabled = !providerId;

        if (!providerId) {
            scheduleSelect.options[0].text = "Select a provider first";
        } else if (!availableCount) {
            scheduleSelect.options[0].text = "No available schedules";
        } else {
            scheduleSelect.options[0].text = "Choose an available schedule";
        }

        updateSummary();
    }

    function updateSummary() {
        const type = getType();
        const provider = getProviderSelect();
        const providerOption = provider.selectedOptions[0];

        const patientOption = patientSelect.selectedOptions[0];
        const scheduleOption = scheduleSelect.selectedOptions[0];

        summaryPatient.textContent = patientOption?.value
            ? patientOption.dataset.name || patientOption.textContent.trim()
            : nameInput?.value.trim() || "New Patient";

        summaryType.textContent =
            type === "doctor" ? "Doctor Consultation" : "Healthcare Service";

        summaryProvider.textContent = providerOption?.value
            ? providerOption.textContent.trim()
            : "Not selected";

        summarySchedule.textContent =
            scheduleOption?.value && !scheduleOption.hidden
                ? scheduleOption.textContent.trim()
                : "Not selected";

        const fee = providerOption?.dataset.fee || 0;

        summaryFee.textContent = Number(fee).toLocaleString("en-BD", {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        });
    }

    typeInputs.forEach((input) => {
        input.addEventListener("change", updateType);
    });

    patientSelect.addEventListener("change", fillPatientDetails);

    [nameInput, phoneInput, emailInput].forEach((input) => {
        input?.addEventListener("input", updateSummary);
    });

    doctorSelect.addEventListener("change", filterSchedules);
    serviceSelect.addEventListener("change", filterSchedules);
    scheduleSelect.addEventListener("change", updateSummary);

    form.addEventListener("submit", function (event) {
        if (!nameInput.value.trim()) {
            event.preventDefault();
            nameInput.focus();
            alert("Please enter the patient name.");
            return;
        }

        if (!phoneInput.value.trim()) {
            event.preventDefault();
            phoneInput.focus();
            alert("Please enter the patient phone number.");
            return;
        }

        const provider = getProviderSelect();

        if (!provider.value) {
            event.preventDefault();
            provider.focus();
            alert("Please select a doctor or service.");
            return;
        }

        if (!scheduleSelect.value) {
            event.preventDefault();
            scheduleSelect.focus();
            alert("Please select an available appointment schedule.");
        }
    });

    if (patientSelect.value) {
        fillPatientDetails();
    }

    updateType();
});
