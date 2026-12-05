(function () {
    function createRenderer(config) {
        const {
            select,
            optionsContainer,
            defaultAvatar,
            setImageFallback,
            updateSelectedPatient,
            closeDropdown,
        } = config;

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

            const image = document.createElement("img");

            image.className = "appointment-patient-avatar";
            image.src = option.dataset.avatar || defaultAvatar;
            image.alt = "";
            setImageFallback(image);

            const info = document.createElement("span");
            info.className = "appointment-patient-option-info";

            const details = document.createElement("span");
            details.className = "appointment-patient-info";

            const name = document.createElement("span");
            name.className = "appointment-patient-option-name";
            name.textContent = option.dataset.name || option.textContent.trim();

            const contact = document.createElement("span");
            contact.className = "appointment-patient-option-contact";
            contact.textContent =
                option.dataset.phone ||
                option.dataset.email ||
                "Contact information unavailable";

            details.appendChild(name);
            details.appendChild(contact);

            info.appendChild(image);
            info.appendChild(details);

            const type = document.createElement("span");
            type.className = "appointment-patient-option-type";

            if (option.dataset.patientType === "guest") {
                type.classList.add("guest");
                type.textContent = "Guest";
            } else {
                type.textContent = "Registered";
            }

            const check = document.createElement("i");
            check.className = "fas fa-check appointment-patient-option-check";

            item.appendChild(info);
            item.appendChild(type);
            item.appendChild(check);

            item.addEventListener("click", function () {
                select.value = option.value;

                select.dispatchEvent(new Event("change", { bubbles: true }));

                updateSelectedPatient();
                closeDropdown();
            });

            return item;
        }

        function renderGroup(title, patients) {
            if (!patients.length) return;

            const label = document.createElement("div");
            label.className = "appointment-patient-group-label";
            label.textContent = title;

            optionsContainer.appendChild(label);

            patients.forEach((option) => {
                optionsContainer.appendChild(createPatientOption(option));
            });
        }

        function renderEmptyState(keyword) {
            const empty = document.createElement("div");
            empty.className = "appointment-patient-empty";

            const icon = document.createElement("i");
            icon.className = "fas fa-user-slash";

            const message = document.createElement("span");
            message.textContent = keyword
                ? "No matching patients found."
                : "No patient records are available.";

            empty.appendChild(icon);
            empty.appendChild(message);

            optionsContainer.appendChild(empty);
        }

        return {
            createPatientOption,
            renderGroup,
            renderEmptyState,
        };
    }

    window.appointmentPatientRenderer = {
        create: createRenderer,
    };
})();
