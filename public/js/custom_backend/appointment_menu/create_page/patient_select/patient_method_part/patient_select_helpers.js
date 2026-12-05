(function () {
    function createHelpers(config) {
        const {
            select,
            avatar,
            patientName,
            patientContact,
            defaultAvatar,
            placeholderName,
            placeholderContact,
        } = config;

        function getPatientOptions() {
            return Array.from(select.options).filter(
                (option) => option.value !== "",
            );
        }

        function setImageFallback(image) {
            image.onerror = function () {
                image.onerror = null;
                image.src = defaultAvatar;
            };
        }

        function updateSelectedPatient() {
            const selected = select.selectedOptions[0];

            if (!selected || !selected.value) {
                avatar.src = defaultAvatar;
                patientName.textContent = placeholderName;
                patientContact.textContent = placeholderContact;
                return;
            }

            avatar.src = selected.dataset.avatar || defaultAvatar;
            setImageFallback(avatar);

            patientName.textContent =
                selected.dataset.name || selected.textContent.trim();

            const type =
                selected.dataset.patientType === "guest"
                    ? "Guest Patient"
                    : "Registered Patient";

            patientContact.textContent =
                selected.dataset.phone || selected.dataset.email || type;
        }

        return {
            getPatientOptions,
            setImageFallback,
            updateSelectedPatient,
        };
    }

    window.appointmentPatientHelpers = {
        create: createHelpers,
    };
})();
