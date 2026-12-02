document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("appointmentEditForm");

    if (!form) return;

    const typeInputs = document.querySelectorAll('input[name="type"]');
    const doctorSelect = document.getElementById("doctor_id");
    const serviceSelect = document.getElementById("service_id");
    const scheduleSelect = document.getElementById("schedule_id");
    const doctorWrapper = document.getElementById("doctorSelectWrapper");
    const serviceWrapper = document.getElementById("serviceSelectWrapper");
    const patientSelect = document.getElementById("patient_id");

    const summaryPatient = document.getElementById("summaryPatient");
    const summaryType = document.getElementById("summaryType");
    const summaryProvider = document.getElementById("summaryProvider");
    const summarySchedule = document.getElementById("summarySchedule");
    const summaryAmount = document.getElementById("summaryAmount");

    function getType() {
        return (
            document.querySelector('input[name="type"]:checked')?.value || ""
        );
    }

    function getProviderSelect() {
        return getType() === "doctor" ? doctorSelect : serviceSelect;
    }

    function filterSchedules() {
        const type = getType();
        const provider = getProviderSelect();
        const providerId = provider?.value || "";
        const previousValue = scheduleSelect.value;

        Array.from(scheduleSelect.options).forEach(function (option, index) {
            if (index === 0) {
                option.hidden = false;
                return;
            }

            const matchesType = option.dataset.type === type;
            const matchesProvider = option.dataset.itemId === providerId;

            option.hidden = !(matchesType && matchesProvider);
        });

        const selectedOption =
            scheduleSelect.options[scheduleSelect.selectedIndex];

        if (selectedOption && selectedOption.value && selectedOption.hidden) {
            scheduleSelect.value = "";
        } else if (previousValue) {
            const previousOption = Array.from(scheduleSelect.options).find(
                (option) => option.value === previousValue && !option.hidden,
            );

            if (previousOption) {
                scheduleSelect.value = previousValue;
            }
        }

        updateSummary();
    }

    function updateProviderFields() {
        const type = getType();

        doctorWrapper.style.display = type === "doctor" ? "" : "none";
        serviceWrapper.style.display = type === "service" ? "" : "none";

        doctorSelect.disabled = type !== "doctor";
        serviceSelect.disabled = type !== "service";

        doctorSelect.required = type === "doctor";
        serviceSelect.required = type === "service";

        filterSchedules();
    }

    function updateSummary() {
        const type = getType();
        const provider = getProviderSelect();
        const providerOption = provider?.options[provider.selectedIndex];
        const scheduleOption =
            scheduleSelect.options[scheduleSelect.selectedIndex];

        summaryType.textContent = type
            ? type === "doctor"
                ? "Doctor Consultation"
                : "Healthcare Service"
            : "Not selected";

        summaryProvider.textContent =
            providerOption && providerOption.value
                ? providerOption.textContent.trim()
                : "Not selected";

        if (scheduleOption && scheduleOption.value) {
            const date = scheduleOption.dataset.date || "";
            const time = scheduleOption.dataset.time || "";

            summarySchedule.textContent = date + " · " + time;
        } else {
            summarySchedule.textContent = "Not selected";
        }

        const fee = parseFloat(providerOption?.dataset.fee || 0);

        summaryAmount.textContent =
            "৳ " +
            fee.toLocaleString("en-BD", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            });
    }

    patientSelect.addEventListener("change", function () {
        const option = patientSelect.options[patientSelect.selectedIndex];

        if (!option || !option.value) return;

        const nameInput = document.getElementById("name");
        const emailInput = document.getElementById("email");

        if (nameInput) {
            nameInput.value = option.dataset.name || "";
        }

        if (emailInput) {
            emailInput.value = option.dataset.email || "";
        }

        summaryPatient.textContent = option.dataset.name || "Not selected";
    });

    typeInputs.forEach(function (input) {
        input.addEventListener("change", updateProviderFields);
    });

    doctorSelect.addEventListener("change", filterSchedules);
    serviceSelect.addEventListener("change", filterSchedules);
    scheduleSelect.addEventListener("change", updateSummary);

    document.getElementById("name").addEventListener("input", function () {
        summaryPatient.textContent = this.value || "Not selected";
    });

    form.addEventListener("submit", function (event) {
        const type = getType();
        const provider = getProviderSelect();

        if (!type || !provider.value || !scheduleSelect.value) {
            event.preventDefault();
            alert(
                "Please select the appointment type, provider and available schedule.",
            );
        }
    });

    updateProviderFields();
    updateSummary();
});
