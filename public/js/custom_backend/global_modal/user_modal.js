document.addEventListener("DOMContentLoaded", function () {
    const userModal = document.getElementById("userModal");

    if (!userModal) {
        return;
    }

    const elements = {
        image: document.getElementById("userModalImage"),
        name: document.getElementById("userModalName"),
        username: document.getElementById("userModalUsername"),
        usernameInfo: document.getElementById("userModalUsernameInfo"),
        email: document.getElementById("userModalEmail"),
        phone: document.getElementById("userModalPhone"),
        phone2: document.getElementById("userModalPhone2"),
    };

    function setText(element, value, fallback = "N/A") {
        if (!element) return;

        element.textContent = value || fallback;
    }

    userModal.addEventListener("show.bs.modal", function (event) {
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

        // User information
        setText(elements.name, data.name, "Unknown User");

        setText(
            elements.username,
            data.username ? `@${data.username}` : "",
            "Username unavailable",
        );

        setText(elements.usernameInfo, data.username);

        setText(elements.email, data.email);
        setText(elements.phone, data.phone);
        setText(elements.phone2, data.phone2);
    });
});
