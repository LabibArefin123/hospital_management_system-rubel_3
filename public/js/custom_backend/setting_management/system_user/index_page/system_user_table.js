(function ($, window) {
    "use strict";

    const SystemUserTable = {
        selectors: {
            table: "#systemUserTable",
            search: "#systemUserSearch",
            role: "#systemUserRoleFilter",
            length: "#systemUserPageLength",
            info: "#systemUserTableInfo",
            pages: "#systemUserPageNumbers",
            previous: "#systemUserPrevious",
            next: "#systemUserNext",
            clear: "#clearSystemUserFilter",
            toggle: "#toggleSystemUserFilter",
        },

        allRows: [],
        filteredRows: [],
        currentPage: 1,
        pageSize: 25,
        sortColumn: null,
        sortDirection: "asc",

        normalize: function (value) {
            return String(value ?? "")
                .toLowerCase()
                .replace(/\s+/g, " ")
                .trim();
        },

        getRows: function () {
            return $(this.selectors.table + " tbody tr").toArray();
        },

        getRoles: function (row) {
            const roleData = $(row).attr("data-role-names");

            if (!roleData) {
                return [];
            }

            try {
                const roles = JSON.parse(roleData);

                return Array.isArray(roles)
                    ? roles.map((role) => this.normalize(role))
                    : [];
            } catch (error) {
                console.error(
                    "[System User Table] Could not parse role data:",
                    error,
                );

                return [];
            }
        },

        getSearchText: function (row) {
            const customText = $(row).attr("data-search-text");

            return this.normalize(customText || $(row).text());
        },

        getPageSize: function () {
            const value = $(this.selectors.length).val();

            if (value === "all") {
                return Math.max(this.filteredRows.length, 1);
            }

            const size = parseInt(value, 10);

            return Number.isInteger(size) && size > 0 ? size : 25;
        },

        applyFilters: function () {
            const searchValue = this.normalize($(this.selectors.search).val());

            const selectedRole = this.normalize($(this.selectors.role).val());

            this.filteredRows = this.allRows.filter((row) => {
                const matchesSearch =
                    !searchValue ||
                    this.getSearchText(row).includes(searchValue);

                const roles = this.getRoles(row);

                const matchesRole =
                    !selectedRole || roles.includes(selectedRole);

                return matchesSearch && matchesRole;
            });

            this.applySorting();

            this.currentPage = 1;

            this.render();
            this.updateFilterButton();
        },

        applySorting: function () {
            if (this.sortColumn === null) {
                return;
            }

            const columnIndex = this.sortColumn;
            const direction = this.sortDirection === "asc" ? 1 : -1;

            this.filteredRows.sort((rowA, rowB) => {
                const valueA = this.normalize(
                    $(rowA).children("td").eq(columnIndex).text(),
                );

                const valueB = this.normalize(
                    $(rowB).children("td").eq(columnIndex).text(),
                );

                return (
                    valueA.localeCompare(valueB, undefined, {
                        numeric: true,
                        sensitivity: "base",
                    }) * direction
                );
            });
        },

        render: function () {
            const total = this.filteredRows.length;
            const pageSize = this.getPageSize();

            const totalPages = Math.max(1, Math.ceil(total / pageSize));

            this.currentPage = Math.min(this.currentPage, totalPages);

            const startIndex = (this.currentPage - 1) * pageSize;
            const endIndex = Math.min(startIndex + pageSize, total);

            const visibleRows = this.filteredRows.slice(startIndex, endIndex);

            // Hide all rows.
            this.allRows.forEach(function (row) {
                row.style.display = "none";
            });

            // Display the current page.
            visibleRows.forEach(function (row, index) {
                row.style.display = "";

                // Update serial number.
                $(row)
                    .children("td")
                    .eq(0)
                    .text(startIndex + index + 1);
            });

            this.renderInfo(startIndex, endIndex, total);
            this.renderPagination(totalPages);
            this.updateSortIndicators();
        },

        renderInfo: function (start, end, total) {
            const first = total > 0 ? start + 1 : 0;

            $(this.selectors.info).text(
                "Showing " + first + " to " + end + " of " + total + " users",
            );
        },

        renderPagination: function (totalPages) {
            const current = this.currentPage;

            $(this.selectors.pages).text(
                "Page " + current + " of " + totalPages,
            );

            $(this.selectors.previous).prop("disabled", current <= 1);

            $(this.selectors.next).prop("disabled", current >= totalPages);
        },

        updateSortIndicators: function () {
            const headers = $(this.selectors.table + " thead th");

            headers.removeClass("system-user-sort-asc system-user-sort-desc");

            if (this.sortColumn === null) {
                return;
            }

            headers
                .eq(this.sortColumn)
                .addClass(
                    this.sortDirection === "asc"
                        ? "system-user-sort-asc"
                        : "system-user-sort-desc",
                );
        },

        updateFilterButton: function () {
            const selectedRole = this.normalize($(this.selectors.role).val());

            $(this.selectors.toggle).toggleClass(
                "active",
                Boolean(selectedRole),
            );
        },

        clearFilters: function () {
            $(this.selectors.search).val("");
            $(this.selectors.role).val("");

            this.applyFilters();
        },

        changePage: function (direction) {
            const totalPages = Math.max(
                1,
                Math.ceil(this.filteredRows.length / this.getPageSize()),
            );

            const nextPage = this.currentPage + direction;

            if (nextPage < 1 || nextPage > totalPages) {
                return;
            }

            this.currentPage = nextPage;
            this.render();
        },

        bindEvents: function () {
            const self = this;

            // Search input.
            $(document)
                .off("input.systemUserTable", this.selectors.search)
                .on(
                    "input.systemUserTable",
                    this.selectors.search,
                    function () {
                        self.applyFilters();
                    },
                );

            // Role filter.
            $(document)
                .off("change.systemUserTable", this.selectors.role)
                .on("change.systemUserTable", this.selectors.role, function () {
                    self.applyFilters();
                });

            // Page length.
            $(document)
                .off("change.systemUserTable", this.selectors.length)
                .on(
                    "change.systemUserTable",
                    this.selectors.length,
                    function () {
                        self.currentPage = 1;
                        self.render();
                    },
                );

            // Previous page.
            $(document)
                .off("click.systemUserTable", this.selectors.previous)
                .on(
                    "click.systemUserTable",
                    this.selectors.previous,
                    function () {
                        self.changePage(-1);
                    },
                );

            // Next page.
            $(document)
                .off("click.systemUserTable", this.selectors.next)
                .on("click.systemUserTable", this.selectors.next, function () {
                    self.changePage(1);
                });

            // Clear filters.
            $(document)
                .off("click.systemUserTable", this.selectors.clear)
                .on("click.systemUserTable", this.selectors.clear, function () {
                    self.clearFilters();
                });

            // Sorting.
            $(document)
                .off(
                    "click.systemUserTableSort",
                    this.selectors.table + " thead th",
                )
                .on(
                    "click.systemUserTableSort",
                    this.selectors.table + " thead th",
                    function () {
                        const columnIndex = $(this).index();

                        // Do not sort #, Picture, or Actions.
                        if ([0, 1, 8].includes(columnIndex)) {
                            return;
                        }

                        if (self.sortColumn === columnIndex) {
                            self.sortDirection =
                                self.sortDirection === "asc" ? "desc" : "asc";
                        } else {
                            self.sortColumn = columnIndex;
                            self.sortDirection = "asc";
                        }

                        self.applyFilters();
                    },
                );
        },

        init: function () {
            const table = $(this.selectors.table);

            if (!table.length) {
                console.error("[System User Table] Table not found.");
                return;
            }

            this.allRows = this.getRows();

            this.bindEvents();
            this.applyFilters();

            console.log("[System User Table] Initialized successfully.", {
                totalUsers: this.allRows.length,
            });
        },
    };

    window.SystemUserTable = SystemUserTable;

    $(function () {
        SystemUserTable.init();
    });
})(jQuery, window);
