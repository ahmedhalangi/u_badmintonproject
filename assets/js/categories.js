document.addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector("#categoryForm");
    const nameInput = document.querySelector("#categoryName");
    const quotaInput = document.querySelector("#maxParticipants");
    const tableBody = document.querySelector("#categoriesTable tbody");
    const feedback = document.querySelector("#categoryFeedback");
    const confirmDeleteBtn = document.querySelector("#confirmDeleteCategoryBtn");
    const deleteConfirmMessage = document.querySelector("#deleteConfirmMessage");
    const deleteModalElement = document.querySelector("#deleteConfirmModal");

    if (!form || !nameInput || !quotaInput || !tableBody) return;
    let rowPendingDelete = null;

    const showFeedback = (message, isError = false) => {
        if (!feedback) return;
        feedback.textContent = message;
        feedback.classList.toggle("text-danger", isError);
        feedback.classList.toggle("text-success", !isError);
    };

    const rowExistsByName = (name, excludeRow = null) => {
        const targetName = name.trim().toLowerCase();
        return Array.from(tableBody.querySelectorAll("tr")).some((row) => {
            if (excludeRow && row === excludeRow) return false;
            const firstCell = row.querySelector("td");
            return firstCell && firstCell.textContent.trim().toLowerCase() === targetName;
        });
    };

    form.addEventListener("submit", (event) => {
        event.preventDefault();

        const categoryName = nameInput.value.trim();
        const maxParticipants = Number.parseInt(quotaInput.value, 10);

        if (!categoryName || Number.isNaN(maxParticipants) || maxParticipants < 1) {
            showFeedback("Please enter a valid category name and participant quota.", true);
            return;
        }

        if (rowExistsByName(categoryName)) {
            showFeedback("That category already exists.", true);
            return;
        }

        const row = document.createElement("tr");
        row.innerHTML = `
            <td>${categoryName}</td>
            <td>${maxParticipants}</td>
            <td class="text-end">
                <button class="btn btn-sm btn-outline-secondary me-2 js-edit-category" type="button">Edit</button>
                <button class="btn btn-sm btn-outline-danger js-delete-category" type="button" data-bs-toggle="modal" data-bs-target="#deleteConfirmModal">Delete</button>
            </td>
        `;

        tableBody.appendChild(row);
        form.reset();
        showFeedback(`Category "${categoryName}" added successfully.`);
    });

    tableBody.addEventListener("click", (event) => {
        const target = event.target;
        if (!(target instanceof HTMLElement)) return;

        const row = target.closest("tr");
        if (!row) return;

        const firstCell = row.children[0];
        const secondCell = row.children[1];
        if (!firstCell || !secondCell) return;

        if (target.classList.contains("js-edit-category")) {
            const currentName = firstCell.textContent.trim();
            const currentQuota = secondCell.textContent.trim();

            const updatedName = window.prompt("Edit category name:", currentName);
            if (updatedName === null) return;
            const trimmedName = updatedName.trim();
            if (!trimmedName) {
                showFeedback("Category name cannot be empty.", true);
                return;
            }
            if (rowExistsByName(trimmedName, row)) {
                showFeedback("Another category already uses that name.", true);
                return;
            }

            const updatedQuota = window.prompt("Edit maximum participants:", currentQuota);
            if (updatedQuota === null) return;
            const parsedQuota = Number.parseInt(updatedQuota, 10);
            if (Number.isNaN(parsedQuota) || parsedQuota < 1) {
                showFeedback("Maximum participants must be a number greater than 0.", true);
                return;
            }

            firstCell.textContent = trimmedName;
            secondCell.textContent = String(parsedQuota);
            showFeedback(`Category "${trimmedName}" updated successfully.`);
            return;
        }

        if (target.classList.contains("js-delete-category")) {
            rowPendingDelete = row;
            const name = firstCell.textContent.trim();
            if (deleteConfirmMessage) {
                deleteConfirmMessage.textContent = `Delete "${name}" permanently?`;
            }
        }
    });

    if (confirmDeleteBtn) {
        confirmDeleteBtn.addEventListener("click", () => {
            if (!rowPendingDelete) return;

            const deletedName = rowPendingDelete.children[0]?.textContent?.trim() || "Category";
            rowPendingDelete.remove();
            rowPendingDelete = null;
            showFeedback(`Category "${deletedName}" deleted successfully.`);

            if (deleteModalElement && window.bootstrap?.Modal) {
                const modalInstance = window.bootstrap.Modal.getInstance(deleteModalElement);
                modalInstance?.hide();
            }
        });
    }

    if (deleteModalElement) {
        deleteModalElement.addEventListener("hidden.bs.modal", () => {
            rowPendingDelete = null;
            if (deleteConfirmMessage) {
                deleteConfirmMessage.textContent = "Delete this category permanently?";
            }
        });
    }
});
