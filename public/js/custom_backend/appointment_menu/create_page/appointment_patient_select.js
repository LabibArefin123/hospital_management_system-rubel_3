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

    const avatar = document.getElementById("appointmentPatientAvatar");
    const patientName = document.getElementById("appointmentPatientName");
    const patientContact = document.getElementById("appointmentPatientContact");

    if (
        !select ||
        !trigger ||
        !dropdown ||
        !search ||
        !optionsContainer ||
        !avatar ||
        !patientName ||
        !patientContact
    ) {
        return;
    }

    const defaultAvatar = avatar.src;
    const placeholderName = "Choose a patient account";
    const placeholderContact = "Search by patient name, email or phone";

    function getPatientOptions() {
        return Array.from(select.options).filter(function (option) {
            return option.value !== "";
        });
    }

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
        if (wrapper.classList.contains("is-open")) {
            closeDropdown();
        } else {
            openDropdown();
        }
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
        patientName.textContent =
            selected.dataset.name || selected.textContent.trim();

        patientContact.textContent =
            selected.dataset.email ||
            selected.dataset.phone ||
            "Registered patient";

        avatar.onerror = function () {
            avatar.onerror = null;
            avatar.src = defaultAvatar;
        };
    }

    function createPatientOption(option) {
        const item = document.createElement("button");

        item.type = "button";
        item.className = "appointment-patient-option";
        item.setAttribute("role", "option");
        item.setAttribute(
            "aria-selected",
            select.value === option.value ? "true" : "false",
        );

        if (select.value === option.value) {
            item.classList.add("active");
        }

        const info = document.createElement("span");
        info.className = "appointment-patient-option-info";

        const image = document.createElement("img");
        image.className = "appointment-patient-avatar";
        image.src = option.dataset.avatar || defaultAvatar;
        image.alt = "";
        image.onerror = function () {
            image.onerror = null;
            image.src = defaultAvatar;
        };

        const details = document.createElement("span");
        details.className = "appointment-patient-info";

        const name = document.createElement("span");
        name.className = "appointment-patient-option-name";
        name.textContent = option.dataset.name || option.textContent.trim();

        const contact = document.createElement("span");
        contact.className = "appointment-patient-option-contact";
        contact.textContent =
            option.dataset.email ||
            option.dataset.phone ||
            "Registered patient";

        details.appendChild(name);
        details.appendChild(contact);

        info.appendChild(image);
        info.appendChild(details);

        const check = document.createElement("i");
        check.className = "fas fa-check appointment-patient-option-check";

        item.appendChild(info);
        item.appendChild(check);

        item.addEventListener("click", function () {
            select.value = option.value;

            select.dispatchEvent(new Event("change", { bubbles: true }));

            updateSelectedPatient();
            closeDropdown();
        });

        return item;
    }

    function renderOptions() {
        const keyword = search.value.trim().toLowerCase();

        optionsContainer.innerHTML = "";

        const patients = getPatientOptions();

        const filteredPatients = patients.filter(function (option) {
            const name = option.dataset.name || option.textContent;
            const email = option.dataset.email || "";
            const phone = option.dataset.phone || "";

            const searchableText = `${name} ${email} ${phone}`.toLowerCase();

            return searchableText.includes(keyword);
        });

        if (filteredPatients.length === 0) {
            const empty = document.createElement("div");

            empty.className = "appointment-patient-empty";

            const icon = document.createElement("i");
            icon.className = "fas fa-user-slash";

            const message = document.createElement("span");
            message.textContent = patients.length
                ? "No matching patients found."
                : "No patient accounts are currently available.";

            empty.appendChild(icon);
            empty.appendChild(message);

            optionsContainer.appendChild(empty);
            return;
        }

        const groupLabel = document.createElement("div");
        groupLabel.className = "appointment-patient-group-label";
        groupLabel.textContent = "Registered Patients";

        optionsContainer.appendChild(groupLabel);

        filteredPatients.forEach(function (option) {
            optionsContainer.appendChild(createPatientOption(option));
        });
    }

    trigger.addEventListener("click", toggleDropdown);

    search.addEventListener("input", renderOptions);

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

    select.addEventListener("change", function () {
        updateSelectedPatient();
        renderOptions();
    });

    updateSelectedPatient();
    renderOptions();
});
