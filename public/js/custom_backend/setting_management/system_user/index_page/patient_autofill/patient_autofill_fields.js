(function (window, $) {
    "use strict";

    const PatientAutoFill = window.PatientAutoFill;

    PatientAutoFill.fillFields = function (data) {
        const elements = this.elements;

        elements.nameInput.val(data.name || "");
        elements.phoneInput.val(data.phone || "");
        elements.emailInput.val(data.email || "");
    };

    PatientAutoFill.clearFields = function () {
        this.fillFields({
            name: "",
            phone: "",
            email: "",
        });
    };
})(window, jQuery);
