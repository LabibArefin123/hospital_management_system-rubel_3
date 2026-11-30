(function ($) {
    "use strict";

    $(document).on("click", "#applySystemUserFilter", function () {
        if (!window.SystemUserFilterState) {
            console.error("SystemUserFilterState is not loaded.");
            return;
        }

        window.SystemUserFilterState.apply();

        /*
         * Close filter section after applying.
         */
        $("#systemUserFilterSection").addClass("d-none");

        $("#toggleSystemUserFilter").attr("aria-expanded", "false");

        $("#systemUserFilterButtonText").text("Filter Users");

        $("#toggleSystemUserFilter").toggleClass(
            "active",
            Boolean($("#systemUserRoleFilter").val()),
        );
    });
})(jQuery);
