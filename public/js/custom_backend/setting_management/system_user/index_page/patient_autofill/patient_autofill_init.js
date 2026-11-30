(function (window, $) {
    "use strict";

    $(document).ready(function () {
        const PatientAutoFill = window.PatientAutoFill;

        if (!PatientAutoFill) {
            return;
        }

        PatientAutoFill.initElements();

        if (
            !PatientAutoFill.elements.appointmentSelect.length ||
            !PatientAutoFill.elements.modal.length
        ) {
            return;
        }

        PatientAutoFill.bindAppointmentChange();
        PatientAutoFill.bindModalClose();
        PatientAutoFill.bindModalOpen();

        PatientAutoFill.reset();
    });
})(window, jQuery);
