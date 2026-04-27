<?php
$pageTitle = "Admin | Participant Tracking";
require __DIR__ . "/../includes/header.php";
$participants = [
    ["name" => "Aiman", "category" => "Men's Singles", "status" => "Confirmed"],
    ["name" => "Siti", "category" => "Women's Singles", "status" => "Confirmed"],
    ["name" => "Jun Wei", "category" => "Mixed Doubles", "status" => "Waitlist"],
    ["name" => "Hana", "category" => "Women's Singles", "status" => "Confirmed"],
];
?>
<section class="app-card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
        <h1 class="section-title mb-0">View Participants By Category</h1>
        <input id="participantSearch" class="form-control w-auto" style="min-width: 280px;" placeholder="Search by name or category">
    </div>
    <div class="table-responsive">
        <table class="table table-theme align-middle" id="participantsTable">
            <thead>
                <tr>
                    <th>Participant Name</th>
                    <th>Category</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($participants as $participant): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($participant["name"]); ?></td>
                        <td><?php echo htmlspecialchars($participant["category"]); ?></td>
                        <td><?php echo htmlspecialchars($participant["status"]); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div id="emptyParticipants" class="empty-state p-4 text-center mt-3 d-none">
        No participants match this search.
    </div>
</section>
<script src="/assets/js/participants.js"></script>
<?php require __DIR__ . "/../includes/footer.php"; ?>
