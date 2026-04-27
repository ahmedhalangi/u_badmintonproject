<?php
$items = nav_items_for_role($role);
?>
<nav class="navbar navbar-expand-lg app-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="/index.php">
            <span class="brand-dot"></span>
            <span>Uniten Badminton Championship</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <?php foreach ($items as $item): ?>
                    <?php $isActive = $currentPath === $item["href"]; ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $isActive ? "active" : ""; ?>" href="<?php echo $item["href"]; ?>">
                            <?php echo htmlspecialchars($item["label"]); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="ms-lg-3 mt-3 mt-lg-0 d-flex align-items-center gap-2">
                <span class="badge role-badge text-uppercase"><?php echo htmlspecialchars($role); ?></span>
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Switch Role
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="?role=guest">Guest</a></li>
                        <li><a class="dropdown-item" href="?role=user">User</a></li>
                        <li><a class="dropdown-item" href="?role=admin">Admin</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</nav>
