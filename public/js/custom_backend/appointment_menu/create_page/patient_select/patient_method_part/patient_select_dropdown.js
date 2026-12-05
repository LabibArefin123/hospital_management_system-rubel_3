(function () {
    function createDropdown(config) {
        const { wrapper, trigger, search, renderOptions } = config;

        function closeDropdown() {
            wrapper.classList.remove("is-open");
            trigger.classList.remove("is-open");
            trigger.setAttribute("aria-expanded", "false");
        }

        function openDropdown() {
            wrapper.classList.add("is-open");
            trigger.classList.add("is-open");
            trigger.setAttribute("aria-expanded", "true");

            search.value = "";
            renderOptions();
            search.focus();
        }

        function toggleDropdown() {
            wrapper.classList.contains("is-open")
                ? closeDropdown()
                : openDropdown();
        }

        return {
            closeDropdown,
            openDropdown,
            toggleDropdown,
        };
    }

    window.appointmentPatientDropdown = {
        create: createDropdown,
    };
})();
