document.addEventListener("DOMContentLoaded", function () {
    const wrapper = document.getElementById("appointmentPatientSelect");

    if (!wrapper) return;

    const select = document.getElementById("patient_id");
    const trigger = document.getElementById("appointmentPatientTrigger");
    const dropdown = document.getElementById("appointmentPatientDropdown");
    const search = document.getElementById("appointmentPatientSearch");
    const optionsContainer = document.getElementById(
        "appointmentPatientOptions",
    );

    const selectedName = document.getElementById("appointmentPatientName");
    const selectedContact = document.getElementById(
        "appointmentPatientContact",
    );
    const selectedAvatar = document.getElementById("appointmentPatientAvatar");

    const defaultImage = "{{ asset('uploads/images/default.jpg') }}";

    if (!select || !trigger || !dropdown || !search || !optionsContainer) {
        return;
    }

    const patientOptions = Array.from(select.options).filter((option) => {
        return (
            option.value.startsWith("user:") ||
            option.value.startsWith("appointment:")
        );
    });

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
                if (image.src !== defaultImage) {
                    image.src = defaultImage;
                }
            },
            { once: true },
        );

        return image;
    }

    function updateSelectedPatient() {
        const option = select.selectedOptions[0];

        if (!option || !option.value) {
            selectedName.textContent = "Select a patient";
            selectedContact.textContent = "Search by name, email or phone";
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

        if (select.value === option.value) {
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

            // Notify existing appointment JavaScript.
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

        // Search across every registered and guest patient.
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

        // Sort registered users and guest patients together.
        filteredOptions.sort((a, b) => {
            return (
                Number(b.dataset.createdAt || 0) -
                Number(a.dataset.createdAt || 0)
            );
        });

        let visiblePatients = filteredOptions;

        // Initial dropdown: display only the latest six.
        if (!query) {
            visiblePatients = filteredOptions.slice(0, 6);

            // Preserve the currently selected patient while editing.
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

    trigger.addEventListener("click", function () {
        if (wrapper.classList.contains("is-open")) {
            closeDropdown();
        } else {
            openDropdown();
        }
    });

    search.addEventListener("input", function () {
        renderPatients(search.value);
    });

    document.addEventListener("click", function (event) {
        if (!wrapper.contains(event.target)) {
            closeDropdown();
        }
    });

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape" && wrapper.classList.contains("is-open")) {
            closeDropdown();
            trigger.focus();
        }
    });

    // Keep the custom selector synchronized with other scripts.
    select.addEventListener("change", updateSelectedPatient);

    // Restore the selected patient when editing or validation fails.
    updateSelectedPatient();
    renderPatients();
});
