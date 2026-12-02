(function () {
    function createMethods(config) {
        const {
            wrapper,
            select,
            trigger,
            search,
            optionsContainer,
            selectedName,
            selectedContact,
            selectedAvatar,
            defaultImage,
            placeholderName,
            placeholderContact,
            patientLimit,
        } = config;

        const patientOptions = Array.from(select.options).filter(
            (option) =>
                option.value.startsWith("user:") ||
                option.value.startsWith("appointment:"),
        );

        function getPatientContact(option) {
            return (
                option.dataset.email ||
                option.dataset.phone ||
                "No contact information"
            );
        }

        function getPatientType(option) {
            return option.dataset.patientType === "guest"
                ? "Guest Patient"
                : "Registered User";
        }

        function createAvatar(option) {
            const image = document.createElement("img");

            image.className = "appointment-patient-avatar";
            image.src = option.dataset.avatar || defaultImage;
            image.alt = "Patient profile";

            image.addEventListener(
                "error",
                function () {
                    image.src = defaultImage;
                },
                { once: true },
            );

            return image;
        }

        function updateSelectedPatient() {
            const option = select.selectedOptions[0];

            if (!option || !option.value) {
                selectedName.textContent = placeholderName;
                selectedContact.textContent = placeholderContact;
                selectedAvatar.src = defaultImage;

                return;
            }

            selectedName.textContent =
                option.dataset.name || option.textContent.trim();

            selectedContact.textContent = getPatientContact(option);

            selectedAvatar.src = option.dataset.avatar || defaultImage;
        }

        function createPatientOption(option) {
            const item = document.createElement("button");

            item.type = "button";
            item.className = "appointment-patient-option";
            item.setAttribute("role", "option");

            const isSelected = select.value === option.value;

            item.setAttribute("aria-selected", isSelected ? "true" : "false");

            if (isSelected) {
                item.classList.add("is-selected");
            }

            item.appendChild(createAvatar(option));

            const info = document.createElement("span");
            info.className = "appointment-patient-option-info";

            const name = document.createElement("span");

            name.className = "appointment-patient-option-name";

            name.textContent = option.dataset.name || option.textContent.trim();

            const contact = document.createElement("span");

            contact.className = "appointment-patient-option-contact";

            contact.textContent = getPatientContact(option);

            info.appendChild(name);
            info.appendChild(contact);

            item.appendChild(info);

            const type = document.createElement("span");

            type.className = "appointment-patient-option-type";

            if (option.dataset.patientType === "guest") {
                type.classList.add("guest");
            }

            type.textContent = getPatientType(option);

            item.appendChild(type);

            const check = document.createElement("i");

            check.className = "fas fa-check appointment-patient-option-check";

            item.appendChild(check);

            item.addEventListener("click", function () {
                select.value = option.value;

                select.dispatchEvent(
                    new Event("change", {
                        bubbles: true,
                    }),
                );

                updateSelectedPatient();
                closeDropdown();
            });

            return item;
        }

        function renderPatients(keyword = "") {
            optionsContainer.replaceChildren();

            const query = keyword.trim().toLowerCase();

            const filteredOptions = patientOptions.filter((option) => {
                const searchableText = [
                    option.dataset.name,
                    option.dataset.email,
                    option.dataset.phone,
                    option.value,
                ]
                    .join(" ")
                    .toLowerCase();

                return searchableText.includes(query);
            });

            filteredOptions.sort((a, b) => {
                return (
                    Number(b.dataset.createdAt || 0) -
                    Number(a.dataset.createdAt || 0)
                );
            });

            let visiblePatients = filteredOptions;

            if (!query) {
                visiblePatients = filteredOptions.slice(0, patientLimit);

                const selectedOption = patientOptions.find(
                    (option) => option.value === select.value,
                );

                if (
                    selectedOption &&
                    !visiblePatients.some(
                        (option) => option.value === selectedOption.value,
                    )
                ) {
                    visiblePatients.push(selectedOption);
                }
            }

            if (!visiblePatients.length) {
                const empty = document.createElement("div");

                empty.className = "appointment-patient-empty";

                const icon = document.createElement("i");
                icon.className = "fas fa-user-slash";

                const message = document.createElement("span");

                message.textContent = query
                    ? "No matching patients found."
                    : "No patients available.";

                empty.append(icon, message);

                optionsContainer.appendChild(empty);

                return;
            }

            const registered = visiblePatients.filter(
                (option) => option.dataset.patientType === "user",
            );

            const guests = visiblePatients.filter(
                (option) => option.dataset.patientType === "guest",
            );

            function appendGroup(label, patients) {
                if (!patients.length) return;

                const heading = document.createElement("div");

                heading.className = "appointment-patient-group-label";

                heading.textContent = label;

                optionsContainer.appendChild(heading);

                patients.forEach((option) => {
                    optionsContainer.appendChild(createPatientOption(option));
                });
            }

            appendGroup("Registered System Users", registered);

            appendGroup("Patients Without Accounts", guests);
        }

        function openDropdown() {
            wrapper.classList.add("is-open");
            trigger.setAttribute("aria-expanded", "true");

            search.value = "";

            renderPatients();

            setTimeout(() => search.focus(), 50);
        }

        function closeDropdown() {
            wrapper.classList.remove("is-open");
            trigger.setAttribute("aria-expanded", "false");
        }

        function toggleDropdown() {
            wrapper.classList.contains("is-open")
                ? closeDropdown()
                : openDropdown();
        }

        return {
            getPatientContact,
            getPatientType,
            createAvatar,
            updateSelectedPatient,
            createPatientOption,
            renderPatients,
            openDropdown,
            closeDropdown,
            toggleDropdown,
        };
    }

    window.appointmentPatientEditMethods = {
        create: createMethods,
    };
})();
