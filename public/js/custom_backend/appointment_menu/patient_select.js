
document.addEventListener("DOMContentLoaded", function () {
    const wrapper = document.getElementById("appointmentPatientSelect");

    if (!wrapper) return;

    const select = document.getElementById("patient_id");
    const trigger = document.getElementById("appointmentPatientTrigger");
    const dropdown = document.getElementById("appointmentPatientDropdown");
    const search = document.getElementById("appointmentPatientSearch");
    const optionsContainer = document.getElementById("appointmentPatientOptions");

    const avatar = document.getElementById("appointmentPatientAvatar");
    const patientName = document.getElementById("appointmentPatientName");
    const patientContact = document.getElementById("appointmentPatientContact");

    const ajaxUrl = wrapper.dataset.ajaxUrl;
    const defaultImage = wrapper.dataset.defaultImage;

    if (
        !select ||
        !trigger ||
        !dropdown ||
        !search ||
        !optionsContainer ||
        !ajaxUrl
    ) {
        return;
    }

    const options = Array.from(select.options).filter(option => option.value);

    let requestController = null;

    // ---------------------------------------------------------
    // Dropdown
    // ---------------------------------------------------------

    function openDropdown() {
        dropdown.classList.add("active");
        trigger.setAttribute("aria-expanded", "true");

        search.value = "";
        renderOptions();

        search.focus();
    }

    function closeDropdown() {
        dropdown.classList.remove("active");
        trigger.setAttribute("aria-expanded", "false");
    }

    trigger.addEventListener("click", function () {
        dropdown.classList.contains("active")
            ? closeDropdown()
            : openDropdown();
    });

    document.addEventListener("click", function (event) {
        if (!wrapper.contains(event.target)) {
            closeDropdown();
        }
    });

    // ---------------------------------------------------------
    // Patient dropdown rendering
    // ---------------------------------------------------------

    function renderOptions() {
        const keyword = search.value.trim().toLowerCase();

        optionsContainer.innerHTML = "";

        const filteredOptions = options.filter(option => {
            const name = option.dataset.name || option.textContent;
            const email = option.dataset.email || "";
            const phone = option.dataset.phone || "";

            const searchableText = `${name} ${email} ${phone}`.toLowerCase();

            return searchableText.includes(keyword);
        });

        if (!filteredOptions.length) {
            const empty = document.createElement("div");
            empty.className = "appointment-patient-empty";
            empty.textContent = "No patients found.";

            optionsContainer.appendChild(empty);
            return;
        }

        filteredOptions.forEach(option => {
            const item = document.createElement("button");

            item.type = "button";
            item.className = "appointment-patient-option";
            item.setAttribute("role", "option");

            if (option.value === select.value) {
                item.classList.add("selected");
                item.setAttribute("aria-selected", "true");
            }

            const image = document.createElement("img");
            image.className = "appointment-patient-option-avatar";
            image.src = option.dataset.avatar || defaultImage;
            image.alt = "Patient";
            image.onerror = function () {
                this.src = defaultImage;
            };

            const info = document.createElement("span");
            info.className = "appointment-patient-option-info";

            const name = document.createElement("span");
            name.className = "appointment-patient-option-name";
            name.textContent = option.dataset.name || option.textContent.trim();

            const contact = document.createElement("span");
            contact.className = "appointment-patient-option-contact";

            contact.textContent =
                option.dataset.email ||
                option.dataset.phone ||
                (option.dataset.patientType === "guest"
                    ? "Guest patient"
                    : "Registered patient");

            info.append(name, contact);
            item.append(image, info);

            item.addEventListener("click", function () {
                selectPatient(option.value);
            });

            optionsContainer.appendChild(item);
        });
    }

    search.addEventListener("input", renderOptions);

    // ---------------------------------------------------------
    // Selected patient display
    // ---------------------------------------------------------

    function updateDisplay(option) {
        if (!option) {
            patientName.textContent = "New Patient / Enter Details Manually";
            patientContact.textContent = "Search by name, email or phone";
            avatar.src = defaultImage;
            return;
        }

        patientName.textContent =
            option.dataset.name || option.textContent.trim();

        patientContact.textContent =
            option.dataset.email ||
            option.dataset.phone ||
            (option.dataset.patientType === "guest"
                ? "Guest patient"
                : "Registered patient");

        avatar.src = option.dataset.avatar || defaultImage;
    }

    // ---------------------------------------------------------
    // AJAX patient information
    // ---------------------------------------------------------

    async function fetchPatientInformation(value) {
        if (!value) return;

        const [type, id] = value.split(":");

        if (!["user", "appointment"].includes(type) || !id) {
            return;
        }

        if (requestController) {
            requestController.abort();
        }

        requestController = new AbortController();

        try {
            const url = new URL(ajaxUrl, window.location.origin);

            url.searchParams.set("type", type);
            url.searchParams.set("id", id);

            const response = await fetch(url, {
                method: "GET",
                headers: {
                    "Accept": "application/json",
                    "X-Requested-With": "XMLHttpRequest"
                },
                signal: requestController.signal
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || "Unable to retrieve patient information.");
            }

            // Make sure the response still belongs to the selected patient.
            if (select.value !== value) return;

            fillPatientDetails(result.data);

        } catch (error) {
            if (error.name === "AbortError") return;

            console.error("Patient AJAX error:", error);

            if (typeof window.backendNotification === "function") {
                window.backendNotification(
                    "error",
                    error.message || "Unable to load patient information."
                );
            }
        }
    }

    // ---------------------------------------------------------
    // Fill existing appointment patient fields
    // ---------------------------------------------------------

    function setFieldValue(fieldName, value) {
        const field =
            document.getElementById(fieldName) ||
            document.querySelector(`[name="${fieldName}"]`);

        if (!field) return;

        field.value = value ?? "";

        field.dispatchEvent(new Event("input", { bubbles: true }));
        field.dispatchEvent(new Event("change", { bubbles: true }));
    }

    function fillPatientDetails(patient) {
        setFieldValue("name", patient.name);
        setFieldValue("email", patient.email);
        setFieldValue("phone", patient.phone);
        setFieldValue("age", patient.age);
        setFieldValue("gender", patient.gender);
    }

    // ---------------------------------------------------------
    // Select patient
    // ---------------------------------------------------------

    function selectPatient(value) {
        select.value = value;

        const selectedOption = select.selectedOptions[0];

        updateDisplay(selectedOption);

        closeDropdown();

        renderOptions();

        fetchPatientInformation(value);
    }

    select.addEventListener("change", function () {
        const selectedOption = select.selectedOptions[0];

        updateDisplay(selectedOption);

        if (select.value) {
            fetchPatientInformation(select.value);
        }

        renderOptions();
    });

    // ---------------------------------------------------------
    // Initial state
    // ---------------------------------------------------------

    const initialOption = select.selectedOptions[0];

    if (initialOption && initialOption.value) {
        updateDisplay(initialOption);

        // Important for edit page and validation redirects.
        fetchPatientInformation(initialOption.value);
    } else {
        updateDisplay(null);
    }
});
