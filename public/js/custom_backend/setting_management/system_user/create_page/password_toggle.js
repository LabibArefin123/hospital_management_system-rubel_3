(function () {
    "use strict";

    document.addEventListener("click", function (event) {
        const button = event.target.closest(".system-user-password-toggle");

        if (!button) {
            return;
        }

        const targetId = button.dataset.target;

        if (!targetId) {
            console.error("Password toggle: data-target is missing.");
            return;
        }

        const input = document.getElementById(targetId);
        const icon = button.querySelector("i");

        if (!input) {
            console.error(`Password toggle: Input #${targetId} not found.`);
            return;
        }

        if (!icon) {
            console.error("Password toggle: Icon element not found.");
            return;
        }

        const isPassword = input.type === "password";

        input.type = isPassword ? "text" : "password";

        icon.classList.toggle("fa-eye", !isPassword);
        icon.classList.toggle("fa-eye-slash", isPassword);

        button.setAttribute(
            "aria-label",
            isPassword ? "Hide password" : "Show password",
        );

        button.setAttribute(
            "title",
            isPassword ? "Hide password" : "Show password",
        );
    });
})();
