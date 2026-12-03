document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("appointmentCreateForm");

    if (!form) return;

    const patientSelect = document.getElementById("patient_id");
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

    if (!patientSelect || !doctorSelect || !serviceSelect || !scheduleSelect)
        return;

    const scheduleOptions = Array.from(scheduleSelect.options)
        .filter((option) => option.value !== "")
        .map((option) => option.cloneNode(true));

    const placeholder = scheduleSelect.options[0];

    function getType() {
        return (
            document.querySelector('input[name="type"]:checked')?.value ||
            "doctor"
        );
    }

    function getProviderSelect() {
        return getType() === "doctor" ? doctorSelect : serviceSelect;
    }

    function getSelectedProvider() {
        return getProviderSelect().value;
    }

    function updateType() {
        const type = getType();

        doctorWrapper.style.display = type === "doctor" ? "block" : "none";

        serviceWrapper.style.display = type === "service" ? "block" : "none";

        doctorSelect.required = type === "doctor";
        serviceSelect.required = type === "service";

        doctorSelect.disabled = type !== "doctor";
        serviceSelect.disabled = type !== "service";

        if (type === "doctor") {
            serviceSelect.value = "";
        } else {
            doctorSelect.value = "";
        }

        filterSchedules();

        updateSummary();
    }

    function filterSchedules() {
        const type = getType();
        const providerId = getSelectedProvider();

        const previousSchedule = scheduleSelect.value;

        scheduleSelect.innerHTML = "";

        const firstOption = document.createElement("option");

        firstOption.value = "";
if (!patientSelect.value) {
    event.preventDefault();

    document.getElementById("appointmentPatientTrigger")?.focus();

    alert("Please select a patient account.");

    return;
}
        let matchingSchedules = scheduleOptions.filter((option) => {
            return (
                option.dataset.type === type &&
                option.dataset.itemId === providerId &&
                providerId !== ""
            );
        });

        if (!providerId) {
            firstOption.textContent = "Select a provider first";
        } else if (matchingSchedules.length === 0) {
            firstOption.textContent = "No available schedules";
        } else {
            firstOption.textContent = "Choose an available schedule";
        }

        scheduleSelect.appendChild(firstOption);

        matchingSchedules.forEach((option) => {
            scheduleSelect.appendChild(option.cloneNode(true));
        });

        scheduleSelect.disabled = !providerId || matchingSchedules.length === 0;

        if (previousSchedule && !scheduleSelect.disabled) {
            const existingSchedule = Array.from(scheduleSelect.options).find(
                (option) => option.value === previousSchedule,
            );

            if (existingSchedule) {
                scheduleSelect.value = previousSchedule;
            }
        }

        updateSummary();
    }

    function updateSummary() {
        const type = getType();

        const provider = getProviderSelect();
        const providerOption = provider.selectedOptions[0];

        const patientOption = patientSelect.selectedOptions[0];
        const scheduleOption = scheduleSelect.selectedOptions[0];

        if (summaryPatient) {
            summaryPatient.textContent = patientOption?.value
                ? patientOption.dataset.name || patientOption.textContent.trim()
                : "Not selected";
        }

        if (summaryType) {
            summaryType.textContent =
                type === "doctor"
                    ? "Doctor Consultation"
                    : "Healthcare Service";
        }

        if (summaryProvider) {
            summaryProvider.textContent = providerOption?.value
                ? providerOption.textContent.trim()
                : "Not selected";
        }

        if (summarySchedule) {
            summarySchedule.textContent = scheduleOption?.value
                ? scheduleOption.textContent.trim()
                : "Not selected";
        }

        if (summaryFee) {
            const fee = Number(providerOption?.dataset.fee || 0);

            summaryFee.textContent = fee.toLocaleString("en-BD", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            });
        }
    }

    typeInputs.forEach((input) => {
        input.addEventListener("change", updateType);
    });

    patientSelect.addEventListener("change", updateSummary);

    doctorSelect.addEventListener("change", filterSchedules);

    serviceSelect.addEventListener("change", filterSchedules);

    scheduleSelect.addEventListener("change", updateSummary);

    form.addEventListener("submit", function (event) {
        const provider = getProviderSelect();

        if (!provider.value) {
            event.preventDefault();

            provider.focus();

            alert("Please select a doctor or healthcare service.");

            return;
        }

        if (!scheduleSelect.value || scheduleSelect.disabled) {
            event.preventDefault();

            scheduleSelect.focus();

            alert("Please select an available appointment schedule.");

            return;
        }

        const selectedSchedule = scheduleSelect.selectedOptions[0];

        if (
            !selectedSchedule ||
            selectedSchedule.dataset.type !== getType() ||
            selectedSchedule.dataset.itemId !== provider.value
        ) {
            event.preventDefault();

            alert("Please select a valid schedule for the selected provider.");

            scheduleSelect.value = "";

            updateSummary();
        }
    });

    updateType();
});
