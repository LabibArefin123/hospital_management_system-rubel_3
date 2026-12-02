document.addEventListener("DOMContentLoaded", function () {
    const gridView = document.getElementById("serviceGridView");
    const tableView = document.getElementById("serviceTableView");
    const viewButtons = document.querySelectorAll(".service-view-btn");
    const searchInput = document.getElementById("serviceSearch");

    if (!gridView || !tableView) return;

    const storageKey = "service_index_view";

    function setView(view) {
        const selectedView = view === "table" ? "table" : "grid";

        gridView.classList.toggle("d-none", selectedView !== "grid");
        tableView.classList.toggle("d-none", selectedView !== "table");

        viewButtons.forEach((button) => {
            const active = button.dataset.view === selectedView;

            button.classList.toggle("active", active);
            button.setAttribute("aria-pressed", active ? "true" : "false");
        });

        try {
            localStorage.setItem(storageKey, selectedView);
        } catch (error) {
            console.warn("Unable to save service view preference.");
        }
    }

    viewButtons.forEach((button) => {
        button.addEventListener("click", function () {
            setView(this.dataset.view);
        });
    });

    if (searchInput) {
        searchInput.addEventListener("input", function () {
            const keyword = this.value.trim().toLowerCase();

            const items = document.querySelectorAll(
                ".service-grid-item, .service-table-row",
            );

            items.forEach((item) => {
                const searchText = (
                    item.dataset.search || item.textContent
                ).toLowerCase();

                item.classList.toggle(
                    "service-search-hidden",
                    !searchText.includes(keyword),
                );
            });
        });
    }

    let savedView = "grid";

    try {
        savedView = localStorage.getItem(storageKey) || "grid";
    } catch (error) {
        savedView = "grid";
    }

    setView(savedView);
});
