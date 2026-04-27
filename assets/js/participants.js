document.addEventListener("DOMContentLoaded", () => {
    const searchInput = document.querySelector("#participantSearch");
    const table = document.querySelector("#participantsTable");
    const emptyState = document.querySelector("#emptyParticipants");

    if (!searchInput || !table || !emptyState) return;

    const rows = Array.from(table.querySelectorAll("tbody tr"));
    const applyFilter = () => {
        const query = searchInput.value.trim().toLowerCase();
        let visibleCount = 0;

        rows.forEach((row) => {
            const rowText = row.textContent.toLowerCase();
            const visible = rowText.includes(query);
            row.classList.toggle("d-none", !visible);
            if (visible) visibleCount += 1;
        });

        emptyState.classList.toggle("d-none", visibleCount > 0);
    };

    searchInput.addEventListener("input", applyFilter);
});
