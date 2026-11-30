(function ($) {
    "use strict";

    $(document).on("click", "#toggleSystemUserFilter", function () {
        const button = $(this);
        const section = $("#systemUserFilterSection");
        const buttonText = $("#systemUserFilterButtonText");

        if (!section.length) {
            console.error("System User Filter Section not found.");
            return;
        }

        section.toggleClass("d-none");

        const isOpen = !section.hasClass("d-none");

        button.attr("aria-expanded", isOpen ? "true" : "false");

        buttonText.text(isOpen ? "Hide Filters" : "Filter Users");

        button.toggleClass("active", isOpen);

        if (isOpen) {
            $("#systemUserRoleFilter").trigger("focus");
        }
    });

    /*
     * Update active filter appearance when role changes.
     */
    $(document).on("change", "#systemUserRoleFilter", function () {
        if (window.SystemUserFilterState) {
            window.SystemUserFilterState.update();
        }
    });
})(jQuery);
