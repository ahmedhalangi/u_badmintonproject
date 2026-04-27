<?php
$pageTitle = "Uniten Badminton Championship | Register";
require __DIR__ . "/includes/header.php";
?>
<section class="app-card p-4">
    <h1 class="section-title mb-3">User Registration</h1>
    <form id="registerForm" class="row g-3" novalidate>
        <div class="col-md-6">
            <label for="fullName" class="form-label">Name</label>
            <input id="fullName" name="fullName" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label for="username" class="form-label">Username</label>
            <input id="username" name="username" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label for="password" class="form-label">Password</label>
            <input id="password" name="password" type="password" class="form-control" minlength="6" required>
        </div>
        <div class="col-md-6">
            <label for="confirmPassword" class="form-label">Confirm Password</label>
            <input id="confirmPassword" name="confirmPassword" type="password" class="form-control" minlength="6" required>
            <div class="field-error" id="passwordError"></div>
        </div>
        <div class="col-12 d-flex justify-content-between align-items-center">
            <span class="form-note">Passwords must match before form submission.</span>
            <button type="submit" class="btn btn-theme">Create Account</button>
        </div>
    </form>
</section>
<script src="/assets/js/register.js"></script>
<?php require __DIR__ . "/includes/footer.php"; ?>
