document.addEventListener("DOMContentLoaded", function () {
    "use strict";

    console.log("[System Delete Modal] INIT");

    const modalElement = document.getElementById("systemDeleteModal");
    const form = document.getElementById("systemDeleteForm");
    const confirmButton = document.getElementById("systemDeleteConfirm");

    const userName = document.getElementById("systemDeleteUserName");
    const userEmail = document.getElementById("systemDeleteUserEmail");
    const userRole = document.getElementById("systemDeleteUserRole");
    const userPicture = document.getElementById("systemDeleteUserPicture");

    const defaultPicture = "uploads/images/default.jpg";

    if (!modalElement || !form || !confirmButton || !userPicture) {
        console.error(
            "[System Delete Modal] Required modal elements are missing.",
        );
        return;
    }

    if (!window.bootstrap || !window.bootstrap.Modal) {
        console.error("[System Delete Modal] Bootstrap 5 Modal API not found.");
        return;
    }

    const deleteModal = bootstrap.Modal.getOrCreateInstance(modalElement);

    let isSubmitting = false;

    function resetModal() {
        form.action = "";

        confirmButton.disabled = false;
        confirmButton.classList.remove("is-loading");
        confirmButton.innerHTML =
            '<i class="fas fa-trash-alt"></i> Delete User';

        if (userName) userName.textContent = "User Name";
        if (userEmail) userEmail.textContent = "Email";
        if (userRole) userRole.textContent = "Role";

        userPicture.onerror = null;
        userPicture.src = defaultPicture;
        userPicture.alt = "Default User Picture";
    }

    // Event delegation supports dynamically added table rows.
    document.addEventListener("click", function (event) {
        const button = event.target.closest(".system-user-delete-btn");

        if (!button) return;

        event.preventDefault();
        event.stopPropagation();

        const deleteUrl = button.dataset.deleteUrl || "";
        const name = button.dataset.userName || "User";
        const email = button.dataset.userEmail || "";
        const role = button.dataset.userRole || "No Role Assigned";

        const picture =
            button.dataset.userPicture ||
            button.dataset.defaultPicture ||
            defaultPicture;

        const fallbackPicture = button.dataset.defaultPicture || defaultPicture;

        console.log("[System Delete Modal] Opening:", {
            userId: button.dataset.userId,
            name: name,
            role: role,
            picture: picture,
            deleteUrl: deleteUrl,
        });

        if (!deleteUrl) {
            console.error("[System Delete Modal] Delete URL is missing.");
            return;
        }

        form.action = deleteUrl;

        if (userName) userName.textContent = name;
        if (userEmail) userEmail.textContent = email;
        if (userRole) userRole.textContent = role;

        // Display the same image selected for the table.
        userPicture.onerror = function () {
            this.onerror = null;
            this.src = fallbackPicture;
        };

        userPicture.src = picture;
        userPicture.alt = name;

        isSubmitting = false;

        confirmButton.disabled = false;
        confirmButton.classList.remove("is-loading");

        confirmButton.innerHTML =
            '<i class="fas fa-trash-alt"></i> Delete User';

        deleteModal.show();
    });

    modalElement.addEventListener("hidden.bs.modal", function () {
        if (!isSubmitting) {
            resetModal();
        }
    });

    form.addEventListener("submit", function (event) {
        if (!form.action) {
            event.preventDefault();
            console.error("[System Delete Modal] Empty form action.");
            return;
        }

        if (isSubmitting) {
            event.preventDefault();
            return;
        }

        isSubmitting = true;

        confirmButton.disabled = true;
        confirmButton.classList.add("is-loading");

        confirmButton.innerHTML =
            '<i class="fas fa-spinner fa-spin"></i> Deleting...';
    });

    console.log("[System Delete Modal] READY");
});
