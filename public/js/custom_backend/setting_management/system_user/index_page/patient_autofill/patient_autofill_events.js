(function (window, $) {
    "use strict";

    const PatientAutoFill = window.PatientAutoFill;

    PatientAutoFill.bindAppointmentChange = function () {
        const elements = this.elements;

        elements.appointmentSelect
            .off("change.patientAutoFill")
            .on("change.patientAutoFill", function () {
                const selected = $(this).find("option:selected");
                const appointmentId = $(this).val();

                if (!appointmentId) {
                    PatientAutoFill.reset();
                    return;
                }

                PatientAutoFill.fillFields({
                    name: selected.attr("data-name"),
                    phone: selected.attr("data-phone"),
                    email: selected.attr("data-email"),
                });

                PatientAutoFill.showSelected();
            });
    };

    PatientAutoFill.bindModalClose = function () {
        this.elements.modal
            .off("hidden.bs.modal.patientAutoFill")
            .on("hidden.bs.modal.patientAutoFill", function () {
                PatientAutoFill.reset();
            });
    };

    PatientAutoFill.bindModalOpen = function () {
        this.elements.modal
            .off("show.bs.modal.patientAutoFill")
            .on("show.bs.modal.patientAutoFill", function () {
                PatientAutoFill.reset();
            });
    };
})(window, jQuery);
