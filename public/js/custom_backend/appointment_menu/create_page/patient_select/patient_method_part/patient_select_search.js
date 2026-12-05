(function () {
    function createSearch(config) {
        const {
            search,
            optionsContainer,
            getPatientOptions,
            renderGroup,
            renderEmptyState,
        } = config;

        function renderOptions() {
            const keyword = search.value.trim().toLowerCase();

            optionsContainer.innerHTML = "";

            const patients = getPatientOptions();

            const filtered = patients.filter((option) => {
                const searchableText = [
                    option.dataset.name,
                    option.dataset.email,
                    option.dataset.phone,
                    option.dataset.patientType,
                ]
                    .join(" ")
                    .toLowerCase();

                return searchableText.includes(keyword);
            });

            if (!filtered.length) {
                renderEmptyState(keyword);
                return;
            }

            renderGroup(
                "Registered Patients",
                filtered.filter(
                    (option) => option.dataset.patientType === "user",
                ),
            );

            renderGroup(
                "Guest Patients",
                filtered.filter(
                    (option) => option.dataset.patientType === "guest",
                ),
            );
        }

        return {
            renderOptions,
        };
    }

    window.appointmentPatientSearch = {
        create: createSearch,
    };
})();
