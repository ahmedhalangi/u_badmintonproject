document.addEventListener("DOMContentLoaded", () => {
    const joinForm = document.querySelector("#joinForm");
    if (!joinForm) return;

    const feedback = document.querySelector("#joinFeedback");
    const submitButton = joinForm.querySelector('button[type="submit"]');

    const setFeedback = (message, isError = false) => {
        if (!feedback) return;
        feedback.textContent = message;
        feedback.classList.toggle("text-danger", isError);
        feedback.classList.toggle("text-success", !isError);
    };

    const getSelected = () => Array.from(
        joinForm.querySelectorAll('input[name="categories[]"]:checked'),
    );

    const updateSelectionFeedback = () => {
        const selected = getSelected().map((input) => input.value);
        if (!selected.length) {
            setFeedback("No category selected yet.");
            return;
        }
        setFeedback(`Selected: ${selected.join(", ")}`);
    };

    joinForm.addEventListener("change", updateSelectionFeedback);
    joinForm.addEventListener("submit", (event) => {
        event.preventDefault();
        const selectedInputs = getSelected();
        const selectedValues = selectedInputs.map((input) => input.value);

        if (!selectedValues.length) {
            setFeedback("Please select at least one category before submitting.", true);
            return;
        }

        if (submitButton) submitButton.disabled = true;

        // Simulate enrollment success for this frontend project.
        window.setTimeout(() => {
            setFeedback(`Enrollment submitted successfully for: ${selectedValues.join(", ")}.`);
            joinForm.reset();
            if (submitButton) submitButton.disabled = false;
        }, 250);
    });
});
