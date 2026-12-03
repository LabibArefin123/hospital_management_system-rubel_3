(function () {
    "use strict";

    window.AppointmentCreateSummary = function ({
        patientSelect,
        scheduleSelect,
        getType,
        getProviderSelect,
    }) {
        const summaryPatient = document.getElementById("summaryPatient");
        const summaryType = document.getElementById("summaryType");
        const summaryProvider = document.getElementById("summaryProvider");
        const summarySchedule = document.getElementById("summarySchedule");
        const summaryFee = document.getElementById("summaryFee");

        function update() {
            const type = getType();
            const provider = getProviderSelect();

            const patientOption = patientSelect.selectedOptions[0];
            const providerOption = provider.selectedOptions[0];
            const scheduleOption = scheduleSelect.selectedOptions[0];

            if (summaryPatient) {
                summaryPatient.textContent = patientOption?.value
                    ? patientOption.dataset.name ||
                      patientOption.textContent.trim()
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

        return { update };
    };
})();
