document.addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector("#registerForm");
    const passwordInput = document.querySelector("#password");
    const confirmInput = document.querySelector("#confirmPassword");
    const errorEl = document.querySelector("#passwordError");

    if (!form || !passwordInput || !confirmInput || !errorEl) return;

    const validatePasswords = () => {
        const password = passwordInput.value.trim();
        const confirm = confirmInput.value.trim();

        if (!password || !confirm) {
            errorEl.textContent = "";
            confirmInput.classList.remove("is-invalid");
            return true;
        }

        if (password !== confirm) {
            errorEl.textContent = "Passwords do not match.";
            confirmInput.classList.add("is-invalid");
            return false;
        }

        errorEl.textContent = "";
        confirmInput.classList.remove("is-invalid");
        return true;
    };

    passwordInput.addEventListener("input", validatePasswords);
    confirmInput.addEventListener("input", validatePasswords);

    form.addEventListener("submit", (event) => {
        if (!validatePasswords()) {
            event.preventDefault();
        }
    });
});
