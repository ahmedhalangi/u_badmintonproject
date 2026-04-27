<?php
require_once __DIR__ . "/bootstrap.php";
$role = current_role();
$pageTitle = $pageTitle ?? "Uniten Badminton Championship";
$currentPath = parse_url($_SERVER["REQUEST_URI"] ?? "", PHP_URL_PATH) ?: "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/styles.css">
</head>
<body>
<?php require __DIR__ . "/navbar.php"; ?>
<main class="container py-4">
