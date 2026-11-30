(function ($) {
    "use strict";

    $(function () {
        console.log("[System User Show] Password module initialized.");

        const modal = $("#changePasswordModal");
        const form = $("#changePasswordForm");

        const userName = $("#modalUserName");
        const userEmail = $("#modalUserEmail");
        const userRole = $("#modalUserRole");
        const userPicture = $("#modalUserPicture");

        const password = $("#password");
        const passwordConfirmation = $("#password_confirmation");

        if (!modal.length || !form.length) {
            console.error(
                "[System User Show] Password modal or form not found.",
            );
            return;
        }

        // Default image comes directly from the modal image element.
        const defaultPicture = userPicture.attr("src");

        /**
         * Reset password visibility buttons and fields.
         */
        function resetPasswordFields() {
            password.val("").attr("type", "password");

            passwordConfirmation.val("").attr("type", "password");

            $(".toggle-password").each(function () {
                $(this)
                    .find("i")
                    .removeClass("fa-eye-slash")
                    .addClass("fa-eye");
            });
        }

        /**
         * Reset modal information.
         */
        function resetModal() {
            form[0].reset();
            form.removeAttr("action");

            userName.text("User Name");
            userEmail.text("user@email.com");
            userRole.text("");

            userPicture
                .off("error")
                .attr("src", defaultPicture)
                .attr("alt", "User");

            resetPasswordFields();
        }

        /**
         * Open modal with selected user's information.
         */
        $(document).on(
            "click",
            ".system-user-change-password-btn",
            function () {
                const button = $(this);

                const userId = button.attr("data-user-id");
                const name = button.attr("data-user-name") || "User";
                const email = button.attr("data-user-email") || "";
                const role = button.attr("data-user-role") || "";

                const picture =
                    button.attr("data-user-picture") ||
                    button.attr("data-default-picture") ||
                    defaultPicture;

                const fallbackPicture =
                    button.attr("data-default-picture") || defaultPicture;

                const passwordUrl = button.attr("data-password-url");

                console.log("[System User Show] Opening password modal:", {
                    userId: userId,
                    name: name,
                    role: role,
                    picture: picture,
                    passwordUrl: passwordUrl,
                });

                if (!userId || !passwordUrl) {
                    console.error(
                        "[System User Show] User ID or password URL is missing.",
                    );
                    return;
                }

                // Set selected user information.
                userName.text(name);
                userEmail.text(email);
                userRole.text(role);

                // Set selected user's profile picture.
                userPicture
                    .off("error")
                    .attr("src", picture)
                    .attr("alt", name)
                    .on("error", function () {
                        $(this).off("error").attr("src", fallbackPicture);
                    });

                // Set form submission URL.
                form.attr("action", passwordUrl);

                // Clear previous password values.
                resetPasswordFields();
            },
        );

        /**
         * Show / hide password.
         * Supports both password fields in the supplied modal.
         */
        $(document).on("click", ".toggle-password", function () {
            const button = $(this);
            const targetId = button.attr("data-target");
            const input = $("#" + targetId);

            if (!targetId || !input.length) {
                console.error(
                    "[System User Show] Password input target not found:",
                    targetId,
                );
                return;
            }

            const isPassword = input.attr("type") === "password";

            input.attr("type", isPassword ? "text" : "password");

            button
                .find("i")
                .toggleClass("fa-eye", !isPassword)
                .toggleClass("fa-eye-slash", isPassword);
        });

        /**
         * Reset modal after closing.
         */
        modal.on("hidden.bs.modal", function () {
            resetModal();
        });

        console.log("[System User Show] Password module READY.");
    });
})(jQuery);
