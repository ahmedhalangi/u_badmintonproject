<?php
$pageTitle = "Admin Dashboard";
require __DIR__ . "/../includes/header.php";
?>
<section class="app-card p-4">
    <h1 class="section-title mb-3">Admin Dashboard</h1>
    <div class="row g-3">
        <div class="col-md-4">
            <div class="p-3 border rounded-3 h-100">
                <h2 class="h5">Category Management</h2>
                <p class="mb-3">Create, update, and remove tournament categories.</p>
                <a href="/admin/categories.php" class="btn btn-theme btn-sm">Open Category</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 border rounded-3 h-100">
                <h2 class="h5">Participant View</h2>
                <p class="mb-3">Search and monitor registrations by category.</p>
                <a href="/admin/participants.php" class="btn btn-theme btn-sm">View Participants</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 border rounded-3 h-100">
                <h2 class="h5">Quota Control</h2>
                <p class="mb-3">Set maximum participants per category clearly.</p>
                <a href="/admin/categories.php" class="btn btn-accent btn-sm">Configure Quota</a>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . "/../includes/footer.php"; ?>
