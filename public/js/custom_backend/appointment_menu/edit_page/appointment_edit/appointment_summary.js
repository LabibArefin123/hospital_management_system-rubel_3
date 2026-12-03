/* =========================================================
   APPOINTMENT EDIT - SUMMARY
========================================================= */

function initAppointmentSummary(elements, providerModule) {
    "use strict";

    const {
        nameInput,
        summaryPatient,
        summaryType,
        summaryProvider,
        summarySchedule,
        summaryAmount,
        scheduleSelect,
    } = elements;

    /*
    |--------------------------------------------------------------------------
    | Date Formatting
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

    /*
    |--------------------------------------------------------------------------
    | Time Formatting
    |--------------------------------------------------------------------------
    */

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
    | Patient Summary
    |--------------------------------------------------------------------------
    */

    function updatePatientSummary() {
        if (summaryPatient) {
            summaryPatient.textContent =
                nameInput.value.trim() || "Not selected";
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Appointment Summary
    |--------------------------------------------------------------------------
    */

    function updateSummary() {
        const type = providerModule.getType();

        const provider = providerModule.getProvider();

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
    | Initial Setup
    |--------------------------------------------------------------------------
    */

    function init() {
        updateSummary();
    }

    return {
        init,
        updateSummary,
        updatePatientSummary,
    };
}
