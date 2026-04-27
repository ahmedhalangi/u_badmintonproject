<?php
$pageTitle = "Admin | Category";
require __DIR__ . "/../includes/header.php";
$categories = [
    ["name" => "Men's Singles", "quota" => 32],
    ["name" => "Women's Singles", "quota" => 24],
    ["name" => "Mixed Doubles", "quota" => 16],
];
?>
<section class="app-card p-4 mb-4">
    <h1 class="section-title mb-3">Category Management</h1>
    <form id="categoryForm" class="row g-3">
        <div class="col-md-5">
            <label class="form-label" for="categoryName">Category Name</label>
            <input id="categoryName" name="categoryName" class="form-control" placeholder="Example: Men's Doubles" required>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="maxParticipants">Maximum Participants</label>
            <input id="maxParticipants" name="maxParticipants" class="form-control" type="number" min="1" placeholder="32" required>
            <div class="form-note">Required field for quota/bonus scoring criteria.</div>
        </div>
        <div class="col-md-3 d-flex align-items-end gap-2">
            <button type="submit" class="btn btn-theme w-100">Add Category</button>
        </div>
    </form>
    <div id="categoryFeedback" class="form-note mt-2"></div>
</section>

<section class="app-card p-4">
    <h2 class="section-title mb-3">Existing Categories</h2>
    <div class="table-responsive">
        <table id="categoriesTable" class="table table-theme align-middle">
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Maximum Participants</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($category["name"]); ?></td>
                        <td><?php echo (int) $category["quota"]; ?></td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-secondary me-2 js-edit-category" type="button">Edit</button>
                            <button class="btn btn-sm btn-outline-danger js-delete-category" type="button" data-bs-toggle="modal" data-bs-target="#deleteConfirmModal">Delete</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title fs-5">Confirm Delete</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="deleteConfirmMessage" class="modal-body">Delete this category permanently?</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button id="confirmDeleteCategoryBtn" type="button" class="btn btn-danger">Delete</button>
            </div>
        </div>
    </div>
</div>
<script src="/assets/js/categories.js"></script>
<?php require __DIR__ . "/../includes/footer.php"; ?>
