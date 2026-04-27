<?php
$pageTitle = "Uniten Badminton Championship | Profile";
require __DIR__ . "/includes/header.php";
?>
<section class="app-card p-4">
    <h1 class="section-title mb-3">Member Profile</h1>
    <form class="row g-3">
        <div class="col-md-6">
            <label for="profileName" class="form-label">Name</label>
            <input id="profileName" class="form-control" value="Alex Tan" required>
        </div>
        <div class="col-md-6">
            <label for="profileUsername" class="form-label">Username</label>
            <input id="profileUsername" class="form-control" value="alex_tan" readonly>
            <div class="form-note">Username is locked and cannot be edited.</div>
        </div>
        <div class="col-md-6">
            <label for="profileEmail" class="form-label">Email</label>
            <input id="profileEmail" class="form-control" type="email" value="alex@example.com" required>
        </div>
        <div class="col-md-6">
            <label for="profilePhone" class="form-label">Phone</label>
            <input id="profilePhone" class="form-control" value="+60 12-345 6789">
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-theme">Save Profile</button>
        </div>
    </form>
</section>
<?php require __DIR__ . "/includes/footer.php"; ?>
