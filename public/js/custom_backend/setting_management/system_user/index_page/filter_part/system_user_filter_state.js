(function (window, $) {
    "use strict";

    window.SystemUserFilterState = {
        getTable: function () {
            if (!$.fn.DataTable || !$.fn.DataTable.isDataTable("#dataTables")) {
                return null;
            }

            return $("#dataTables").DataTable();
        },

        getRole: function () {
            return $("#systemUserRoleFilter").val() || "";
        },

        updateButton: function () {
            const role = this.getRole();
            const button = $("#toggleSystemUserFilter");

            button.toggleClass("active", Boolean(role));
        },

        apply: function () {
            const table = this.getTable();

            if (!table) {
                console.error(
                    "System Users DataTable has not been initialized.",
                );
                return;
            }

            const role = this.getRole();

            const escapedRole = $.fn.dataTable.util.escapeRegex(role);

            /*
             * Role is the second column (index 1).
             * Exact matching prevents partial role matches.
             */
            table
                .column(1)
                .search(role ? "^" + escapedRole + "$" : "", true, false)
                .draw();

            this.updateButton();
        },

        clear: function () {
            $("#systemUserRoleFilter").val("");

            this.apply();
        },

        update: function () {
            this.updateButton();
        },
    };
})(window, jQuery);
