<?php
// Fetch pending request counts for sidebar badges
$_db = Database::getInstance();

$_pendingCorrections = (int)$_db->query("SELECT COUNT(*) FROM attendance_requests WHERE status = 'pending'")->fetchColumn();
$_pendingLeaves = (int)$_db->query("SELECT COUNT(*) FROM leave_requests WHERE status = 'pending'")->fetchColumn();
$_pendingWfh = (int)$_db->query("SELECT COUNT(*) FROM wfh_requests WHERE status = 'pending'")->fetchColumn();
$_pendingProfile = (int)$_db->query("SELECT COUNT(*) FROM profile_update_requests WHERE status = 'pending'")->fetchColumn();
?>

<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-white sidebar offcanvas-md offcanvas-start" tabindex="-1">
    <div class="position-sticky pt-3 sidebar-sticky">
        <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted text-uppercase">
            <span>Admin Control Panel</span>
        </h6>
        <ul class="nav flex-column mb-2">
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/dashboard') !== false ? 'active' : '' ?>" href="<?= base_url('admin/dashboard') ?>">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/employees') !== false ? 'active' : '' ?>" href="<?= base_url('admin/employees') ?>">
                    <i class="bi bi-people me-2"></i> Employees
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/departments') !== false ? 'active' : '' ?>" href="<?= base_url('admin/departments') ?>">
                    <i class="bi bi-building me-2"></i> Departments
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/admin/attendance') !== false && strpos($_SERVER['REQUEST_URI'], '/admin/attendance/logs') === false) ? 'active' : '' ?>" href="<?= base_url('admin/attendance') ?>">
                    <i class="bi bi-calendar-check me-2"></i> Manage Attendance
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/attendance/logs') !== false ? 'active' : '' ?>" href="<?= base_url('admin/attendance/logs') ?>">
                    <i class="bi bi-clock-history me-2"></i> Attendance Logs
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/requests') !== false ? 'active' : '' ?>" href="<?= base_url('admin/requests') ?>">
                    <i class="bi bi-envelope-exclamation me-2"></i> Correction Requests
                    <?php if($_pendingCorrections > 0): ?>
                        <span class="badge bg-danger rounded-pill ms-auto"><?= $_pendingCorrections ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/leaves') !== false ? 'active' : '' ?>" href="<?= base_url('admin/leaves') ?>">
                    <i class="bi bi-airplane me-2"></i> Leave Applications
                    <?php if($_pendingLeaves > 0): ?>
                        <span class="badge bg-danger rounded-pill ms-auto"><?= $_pendingLeaves ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/wfh-requests') !== false ? 'active' : '' ?>" href="<?= base_url('admin/wfh-requests') ?>">
                    <i class="bi bi-house-door-fill text-primary me-2"></i> WFH Requests
                    <?php if($_pendingWfh > 0): ?>
                        <span class="badge bg-danger rounded-pill ms-auto"><?= $_pendingWfh ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/profile-requests') !== false ? 'active' : '' ?>" href="<?= base_url('admin/profile-requests') ?>">
                    <i class="bi bi-person-lines-fill me-2"></i> Profile Requests
                    <?php if($_pendingProfile > 0): ?>
                        <span class="badge bg-danger rounded-pill ms-auto"><?= $_pendingProfile ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/reports') !== false ? 'active' : '' ?>" href="<?= base_url('admin/reports') ?>">
                    <i class="bi bi-file-earmark-bar-graph me-2"></i> Reports
                </a>
            </li>
            <li class="nav-item mt-4">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/holidays') !== false ? 'active' : '' ?>" href="<?= base_url('admin/holidays') ?>">
                    <i class="bi bi-calendar2-range me-2"></i> Manage Holidays
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/announcements') !== false ? 'active' : '' ?>" href="<?= base_url('admin/announcements') ?>">
                    <i class="bi bi-megaphone me-2"></i> Notice Board
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/settings') !== false ? 'active' : '' ?>" href="<?= base_url('admin/settings') ?>">
                    <i class="bi bi-gear me-2"></i> System Settings
                </a>
            </li>
        </ul>
    </div>
</nav>
