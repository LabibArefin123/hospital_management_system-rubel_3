(function ($) {
    "use strict";

    $(document)
        .off("click.systemUserFilterToggle", "#toggleSystemUserFilter")
        .on(
            "click.systemUserFilterToggle",
            "#toggleSystemUserFilter",
            function () {
                const button = $(this);
                const section = $("#systemUserFilterSection");
                const buttonText = $("#systemUserFilterButtonText");

                if (!section.length) {
                    console.error(
                        "[System User Filter] Filter section not found.",
                    );
                    return;
                }

                section.toggleClass("d-none");

                const isOpen = !section.hasClass("d-none");

                button.attr("aria-expanded", isOpen ? "true" : "false");

                buttonText.text(isOpen ? "Hide Filters" : "Filter Users");

                if (isOpen) {
                    $("#systemUserRoleFilter").trigger("focus");
                }
            },
        );
})(jQuery);
