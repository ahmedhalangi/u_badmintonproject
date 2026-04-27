<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function current_role(): string
{
    if (isset($_GET["role"])) {
        $role = strtolower(trim((string) $_GET["role"]));
        if (in_array($role, ["guest", "user", "admin"], true)) {
            $_SESSION["role"] = $role;
        }
    }

    return $_SESSION["role"] ?? "guest";
}

function nav_items_for_role(string $role): array
{
    $common = [
        ["label" => "Home", "href" => "/index.php"],
    ];

    if ($role === "guest") {
        return array_merge($common, [
            ["label" => "Register", "href" => "/register.php"],
            ["label" => "Join Tournament", "href" => "/join.php"],
        ]);
    }

    if ($role === "user") {
        return array_merge($common, [
            ["label" => "Join Tournament", "href" => "/join.php"],
            ["label" => "My Profile", "href" => "/profile.php"],
        ]);
    }

    return array_merge($common, [
        ["label" => "Dashboard", "href" => "/admin/dashboard.php"],
        ["label" => "Category", "href" => "/admin/categories.php"],
        ["label" => "Participants", "href" => "/admin/participants.php"],
    ]);
}
