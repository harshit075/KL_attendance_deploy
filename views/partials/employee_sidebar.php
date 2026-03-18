<?php
// Fetch pending request counts for employee sidebar badges (only for logged-in employee)
if (isset($_SESSION['user_id'])) {
    $_db = Database::getInstance();
    $_empStmt = $_db->prepare("SELECT id FROM employees WHERE user_id = ?");
    $_empStmt->execute([$_SESSION['user_id']]);
    $_empRow = $_empStmt->fetch();
    $_empId = $_empRow['id'] ?? 0;

    $_pendingMyLeaves = 0;
    $_pendingMyWfh = 0;
    if($_empId) {
        $_pendingMyLeaves = (int)$_db->prepare("SELECT COUNT(*) FROM leave_requests WHERE employee_id = ? AND status = 'pending'")->execute([$_empId]) ? 0 : 0;
        $_stmt1 = $_db->prepare("SELECT COUNT(*) FROM leave_requests WHERE employee_id = ? AND status = 'pending'");
        $_stmt1->execute([$_empId]);
        $_pendingMyLeaves = (int)$_stmt1->fetchColumn();

        $_stmt2 = $_db->prepare("SELECT COUNT(*) FROM wfh_requests WHERE employee_id = ? AND status = 'pending'");
        $_stmt2->execute([$_empId]);
        $_pendingMyWfh = (int)$_stmt2->fetchColumn();
    }
}
?>

<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-white sidebar offcanvas-md offcanvas-start border-end" tabindex="-1">
    <div class="position-sticky pt-3 sidebar-sticky">
        <div class="px-3 mb-3 d-none d-md-block">
            <h6 class="text-uppercase text-muted fw-bold small">Employee Menu</h6>
        </div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/employee/dashboard') !== false ? 'active' : '' ?>" href="<?= base_url('employee/dashboard') ?>">
                    <i class="bi bi-speedometer2 text-primary"></i>
                    Overview
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/employee/attendance/history') !== false ? 'active' : '' ?>" href="<?= base_url('employee/attendance/history') ?>">
                    <i class="bi bi-calendar3 text-success"></i>
                    Attendance History
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/employee/attendance/logs') !== false ? 'active' : '' ?>" href="<?= base_url('employee/attendance/logs') ?>">
                    <i class="bi bi-journal-text text-secondary"></i>
                    Audit Logs
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/employee/leaves') !== false ? 'active' : '' ?>" href="<?= base_url('employee/leaves') ?>">
                    <i class="bi bi-airplane text-warning"></i>
                    Leave Application
                    <?php if(!empty($_pendingMyLeaves) && $_pendingMyLeaves > 0): ?>
                        <span class="badge bg-warning text-dark rounded-pill ms-auto"><?= $_pendingMyLeaves ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/employee/wfh') !== false ? 'active' : '' ?>" href="<?= base_url('employee/wfh') ?>">
                    <i class="bi bi-house-door-fill text-primary me-2"></i>
                    WFH Requests
                    <?php if(!empty($_pendingMyWfh) && $_pendingMyWfh > 0): ?>
                        <span class="badge bg-warning text-dark rounded-pill ms-auto"><?= $_pendingMyWfh ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/employee/profile') !== false ? 'active' : '' ?>" href="<?= base_url('employee/profile') ?>">
                    <i class="bi bi-person-badge text-info"></i>
                    My Profile
                </a>
            </li>
        </ul>
    </div>
</nav>
