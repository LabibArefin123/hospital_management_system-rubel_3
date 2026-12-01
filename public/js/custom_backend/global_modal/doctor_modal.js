/* ==========================================
   DOCTOR DETAILS MODAL
========================================== */

document.addEventListener("DOMContentLoaded", function () {
    "use strict";

    const doctorModal = document.getElementById("doctorModal");

    if (!doctorModal) {
        return;
    }

    const getElement = (id) => {
        return doctorModal.querySelector(`#${id}`);
    };

    const setText = (id, value, fallback = "N/A") => {
        const element = getElement(id);

        if (element) {
            const text = String(value ?? "").trim();

            element.textContent = text || fallback;
        }
    };

    doctorModal.addEventListener("show.bs.modal", function (event) {
        const button = event.relatedTarget;

        if (!button) {
            return;
        }

        const data = button.dataset;

        // ==========================================
        // BASIC DOCTOR INFORMATION
        // ==========================================

        setText("doctorModalName", data.name);
        setText("doctorModalEmail", data.email);
        setText("doctorModalSpeciality", data.speciality);

        // ==========================================
        // DOCTOR STATISTICS
        // ==========================================

        setText("doctorModalExperience", data.experience, "0");
        setText("doctorModalPatients", data.patients, "0");
        setText("doctorModalSuccessRate", data.successRate, "0");
        setText("doctorModalFee", data.fee, "0");

        // ==========================================
        // PROFESSIONAL INFORMATION
        // ==========================================

        setText("doctorModalQualification", data.qualification);
        setText("doctorModalLocation", data.location);
        setText("doctorModalAbout", data.about, "No information available.");

        // ==========================================
        // DOCTOR PROFILE IMAGE
        // ==========================================

        const image = getElement("doctorModalImage");

        if (image) {
            const defaultImage =
                data.defaultImage || image.dataset.defaultImage || "";

            image.onerror = function () {
                if (this.src !== defaultImage && defaultImage) {
                    this.src = defaultImage;
                }

                this.onerror = null;
            };

            image.src = data.image || defaultImage;
        }

        // ==========================================
        // DOCTOR AVAILABILITY
        // ==========================================

        const availability = getElement("doctorModalAvailability");

        if (availability) {
            const availabilityText = String(data.availability || "").trim();

            const isAvailable = availabilityText.toLowerCase() === "available";

            availability.className = isAvailable
                ? "doctor-availability"
                : "doctor-availability doctor-unavailable";

            // Clear previous content safely.
            availability.replaceChildren();

            const icon = document.createElement("i");

            icon.className = isAvailable
                ? "fas fa-check-circle"
                : "fas fa-clock";

            const text = document.createTextNode(
                " " + (availabilityText || "Not specified"),
            );

            availability.append(icon, text);
        }
    });
});
