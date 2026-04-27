document.addEventListener("DOMContentLoaded", () => {
    const roleSelect = document.querySelector("#roleSelect");
    const roleBadge = document.querySelector("#roleBadge");
    const navItems = Array.from(document.querySelectorAll("[data-roles]"));
    const currentPath = window.location.pathname.replace(/\\/g, "/");

    const validRoles = ["guest", "user", "admin"];
    const savedRole = localStorage.getItem("appRole");
    let role = validRoles.includes(savedRole) ? savedRole : "guest";

    const renderRoleNav = () => {
        navItems.forEach((item) => {
            const allowed = (item.getAttribute("data-roles") || "").split(",");
            const visible = allowed.includes(role);
            item.classList.toggle("d-none", !visible);
        });

        if (roleBadge) {
            roleBadge.textContent = role.toUpperCase();
        }

        const navLinks = Array.from(document.querySelectorAll(".navbar .nav-link"));
        navLinks.forEach((link) => {
            const href = link.getAttribute("href") || "";
            const isActive = currentPath.endsWith(href.replace("./", "/")) || currentPath.endsWith(href);
            link.classList.toggle("active", isActive);
        });
    };

    if (roleSelect) {
        roleSelect.value = role;
        roleSelect.addEventListener("change", () => {
            role = roleSelect.value;
            localStorage.setItem("appRole", role);
            renderRoleNav();
        });
    }

    renderRoleNav();
});
