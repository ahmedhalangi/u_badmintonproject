<?php
$pageTitle = "Uniten Badminton Championship | Home";
require __DIR__ . "/includes/header.php";
?>
<section class="app-card p-4 p-lg-5">
    <h1 class="display-6 fw-bold text-success">Welcome to the Uniten Badminton Championship System</h1>
    <p class="lead text-secondary mt-3">
        Manage categories, track participants, and register players with a modern, responsive interface.
    </p>
    <div class="row g-3 mt-2">
        <div class="col-md-4">
            <div class="p-3 border rounded-3 h-100">
                <h2 class="section-title">Guest Flow</h2>
                <p class="mb-0">Register quickly and browse tournament categories before joining.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 border rounded-3 h-100">
                <h2 class="section-title">User Flow</h2>
                <p class="mb-0">Join available events and maintain profile details with clear forms.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 border rounded-3 h-100">
                <h2 class="section-title">Admin Flow</h2>
                <p class="mb-0">Handle category management, quota setup, and participant tracking efficiently.</p>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . "/includes/footer.php"; ?>
