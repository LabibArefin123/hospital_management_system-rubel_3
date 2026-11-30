(function ($) {
    "use strict";

    $(document).on("click", "#clearSystemUserFilter", function () {
        if (!window.SystemUserFilterState) {
            console.error("SystemUserFilterState is not loaded.");
            return;
        }

        window.SystemUserFilterState.clear();
    });
})(jQuery);
