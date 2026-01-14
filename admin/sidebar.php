<?php
require_once __DIR__ . '/../classes/User.php';
$sidebarUser = new User();
$sidebarUserData = $sidebarUser->getById($_SESSION['user_id']);
$pendingTeachers = $sidebarUser->getPendingTeachers();
$pendingCount = count($pendingTeachers);
?>
<div class="dashboard-sidebar p-3">
    <div class="text-center mb-3">
        <img src="<?= $sidebarUserData['profile_image'] ? '../uploads/profiles/' . $sidebarUserData['profile_image'] : '../assets/img/avatar.png' ?>" 
             class="rounded-circle mb-2" width="80" height="80" style="object-fit: cover;" alt="">
        <h6 class="mb-0"><?= $_SESSION['user_name'] ?></h6>
        <small class="text-muted">Administrator</small>
    </div>
    <hr>
    <nav class="nav flex-column">
        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>" href="dashboard.php">
            <i class="bi bi-speedometer2 me-2"></i>Dashboard
        </a>
        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'users.php' ? 'active' : '' ?>" href="users.php">
            <i class="bi bi-people me-2"></i>Users
        </a>
        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'pending-teachers.php' ? 'active' : '' ?>" href="pending-teachers.php">
            <i class="bi bi-person-check me-2"></i>Pending Teachers
            <?php if ($pendingCount > 0): ?>
            <span class="badge bg-danger ms-1"><?= $pendingCount ?></span>
            <?php endif; ?>
        </a>
        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'courses.php' ? 'active' : '' ?>" href="courses.php">
            <i class="bi bi-book me-2"></i>Courses
        </a>
        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'categories.php' ? 'active' : '' ?>" href="categories.php">
            <i class="bi bi-folder me-2"></i>Categories
        </a>
        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'payments.php' ? 'active' : '' ?>" href="payments.php">
            <i class="bi bi-credit-card me-2"></i>Payments
        </a>
        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'profile.php' ? 'active' : '' ?>" href="profile.php">
            <i class="bi bi-person me-2"></i>Profile
        </a>
        <hr>
        <a class="nav-link text-danger" href="../logout.php">
            <i class="bi bi-box-arrow-right me-2"></i>Logout
        </a>
    </nav>
</div>
