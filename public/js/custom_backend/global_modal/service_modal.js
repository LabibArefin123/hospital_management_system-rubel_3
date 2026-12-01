document.addEventListener("DOMContentLoaded", function () {
    const serviceModal = document.getElementById("serviceModal");

    if (!serviceModal) {
        return;
    }

    const elements = {
        image: document.getElementById("serviceModalImage"),
        title: document.getElementById("serviceModalTitle"),
        price: document.getElementById("serviceModalPrice"),
        description: document.getElementById("serviceModalDescription"),
        instructions: document.getElementById("serviceModalInstructions"),
    };

    function setText(element, value, fallback = "N/A") {
        if (!element) return;

        element.textContent = value || fallback;
    }

    function parseInstructions(value) {
        if (!value) return [];

        try {
            const parsed = JSON.parse(value);

            if (Array.isArray(parsed)) {
                return parsed;
            }

            return [parsed];
        } catch (error) {
            console.error("[Service Modal] Invalid instructions JSON:", error);
            return [];
        }
    }

    function renderInstructions(value) {
        if (!elements.instructions) return;

        const instructions = parseInstructions(value);

        elements.instructions.replaceChildren();

        if (!instructions.length) {
            elements.instructions.textContent = "No instructions available.";
            return;
        }

        const list = document.createElement("ul");
        list.className = "service-instructions-list";

        instructions.forEach(function (instruction) {
            const item = document.createElement("li");

            if (typeof instruction === "string") {
                item.textContent = instruction;
            } else if (
                instruction !== null &&
                typeof instruction === "object"
            ) {
                const text =
                    instruction.instruction ??
                    instruction.title ??
                    instruction.name ??
                    instruction.description ??
                    "";

                item.textContent = String(text || JSON.stringify(instruction));
            } else {
                item.textContent = String(instruction);
            }

            list.appendChild(item);
        });

        elements.instructions.appendChild(list);
    }

    serviceModal.addEventListener("show.bs.modal", function (event) {
        const trigger = event.relatedTarget;

        if (!trigger) return;

        const data = trigger.dataset;

        // Image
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

        // Basic information
        setText(elements.title, data.title, "Service");

        setText(
            elements.price,
            data.price ? `৳${data.price}` : "",
            "Price unavailable",
        );

        setText(
            elements.description,
            data.description,
            "No description available.",
        );

        // Instructions array
        renderInstructions(data.instructions);
    });
});
