(function (window, $) {
    "use strict";

    window.PatientAutoFill = window.PatientAutoFill || {};

    const PatientAutoFill = window.PatientAutoFill;

    PatientAutoFill.elements = {};

    PatientAutoFill.initElements = function () {
        this.elements = {
            appointmentSelect: $("#patientAppointment"),
            nameInput: $("#patientUserName"),
            phoneInput: $("#patientUserPhone"),
            emailInput: $("#patientUserEmail"),
            passwordInput: $("#patientUserPassword"),
            confirmationInput: $("#patientUserPasswordConfirmation"),
            infoBox: $("#patientUserInfo"),
            submitButton: $("#patientUserSubmit"),
            modal: $("#patientUserModal"),
            form: $("#patientUserForm"),
        };
    };
})(window, jQuery);
