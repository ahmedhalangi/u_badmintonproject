<?php
$pageTitle = "Uniten Badminton Championship | Join Tournament";
require __DIR__ . "/includes/header.php";
$categories = [
    ["name" => "Men's Singles", "status" => "open"],
    ["name" => "Women's Singles", "status" => "open"],
    ["name" => "Mixed Doubles", "status" => "full"],
    ["name" => "Men's Doubles", "status" => "open"],
];
?>
<section class="app-card p-4">
    <h1 class="section-title mb-3">Join Tournament</h1>
    <p class="form-note">Select your category. Full categories are disabled automatically.</p>
    <form id="joinForm" class="mt-3">
        <div class="row g-3">
            <?php foreach ($categories as $index => $category): ?>
                <?php $isFull = $category["status"] === "full"; ?>
                <div class="col-md-6">
                    <label class="w-100 border rounded-3 p-3 d-flex align-items-center justify-content-between <?php echo $isFull ? "is-full" : ""; ?>">
                        <span class="d-flex align-items-center gap-2">
                            <input type="checkbox" name="categories[]" value="<?php echo htmlspecialchars($category["name"]); ?>" <?php echo $isFull ? "disabled" : ""; ?>>
                            <span><?php echo htmlspecialchars($category["name"]); ?></span>
                        </span>
                        <?php if ($isFull): ?>
                            <span class="status-full">FULL</span>
                        <?php endif; ?>
                    </label>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="mt-3 d-flex justify-content-between align-items-center">
            <div id="joinFeedback" class="form-note">No category selected yet.</div>
            <button type="submit" class="btn btn-accent">Submit Enrollment</button>
        </div>
    </form>
</section>
<?php require __DIR__ . "/includes/footer.php"; ?>
