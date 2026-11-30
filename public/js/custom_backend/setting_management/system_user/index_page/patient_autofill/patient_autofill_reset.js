(function (window, $) {
    "use strict";

    const PatientAutoFill = window.PatientAutoFill;

    PatientAutoFill.reset = function () {
        const elements = this.elements;

        if (elements.form.length) {
            elements.form[0].reset();
        }

        this.clearFields();

        elements.passwordInput.val("");
        elements.confirmationInput.val("");

        elements.infoBox
            .removeClass("alert-success alert-danger")
            .addClass("alert-info")
            .html(
                '<i class="fas fa-info-circle mr-1"></i>' +
                    "Select an appointment to fill patient information.",
            );

        elements.submitButton.prop("disabled", true).removeClass("is-loading");
    };

    PatientAutoFill.showSelected = function () {
        const elements = this.elements;

        elements.infoBox
            .removeClass("alert-info alert-danger")
            .addClass("alert-success")
            .html(
                '<i class="fas fa-check-circle mr-1"></i>' +
                    "Patient information loaded. You can edit the email address before saving.",
            );

        elements.submitButton.prop("disabled", false);
    };
})(window, jQuery);
