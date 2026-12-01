document.addEventListener("DOMContentLoaded", function () {
    const nonUserModal = document.getElementById("nonUserModal");

    if (!nonUserModal) {
        return;
    }

    const elements = {
        image: document.getElementById("nonUserModalImage"),
        name: document.getElementById("nonUserModalName"),
        phone: document.getElementById("nonUserModalPhone"),
        appointment: document.getElementById("nonUserModalAppointment"),
    };

    function setText(element, value, fallback = "N/A") {
        if (!element) return;

        element.textContent = value || fallback;
    }

    nonUserModal.addEventListener("show.bs.modal", function (event) {
        const trigger = event.relatedTarget;

        if (!trigger) return;

        const data = trigger.dataset;

        // Profile image
        if (elements.image) {
            const defaultImage = data.defaultImage || "";
            const image = data.image || defaultImage;

            elements.image.src = image;
            elements.image.dataset.defaultImage = defaultImage;

            elements.image.onerror = function () {
                this.onerror = null;
                this.src = this.dataset.defaultImage;
            };
        }

        // Guest patient information
        setText(elements.name, data.name, "Guest Patient");

        setText(elements.phone, data.phone);

        setText(elements.appointment, data.appointment);
    });
});
