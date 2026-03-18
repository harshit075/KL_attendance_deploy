<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php
        $tabTitle = $title ?? 'Dashboard';
        // Show total pending notifications in tab title for admins
        if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
            try {
                $_tdb = Database::getInstance();
                $_totalPending = 
                    (int)$_tdb->query("SELECT COUNT(*) FROM attendance_requests WHERE status='pending'")->fetchColumn() +
                    (int)$_tdb->query("SELECT COUNT(*) FROM leave_requests WHERE status='pending'")->fetchColumn() +
                    (int)$_tdb->query("SELECT COUNT(*) FROM wfh_requests WHERE status='pending'")->fetchColumn() +
                    (int)$_tdb->query("SELECT COUNT(*) FROM profile_update_requests WHERE status='pending'")->fetchColumn();
                if ($_totalPending > 0) $tabTitle = "({$_totalPending}) " . $tabTitle;
            } catch(Exception $e) { /* silently skip if tables not ready */ }
        }
        echo $tabTitle;
    ?> - Kadel Labs Attendance</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?= base_url('assets/favicon.ico') ?>">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <link href="<?= base_url('assets/css/style.css?v=1.1') ?>" rel="stylesheet">
    <!-- Chart.js for Dashboards -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    
    <!-- Top Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
        <div class="container-fluid">
            <!-- Mobile Toggle Button -->
            <button class="navbar-toggler me-2 d-md-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <a class="navbar-brand fw-bold" href="#">
                <i class="bi bi-clock-history me-2"></i>Kadel Labs
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <ul class="navbar-nav ms-auto mb-2 mb-md-0">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i> <?= escape($_SESSION['user_email'] ?? 'User') ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow">
                            <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'employee'): ?>
                                <li><a class="dropdown-item" href="<?= base_url('employee/profile') ?>"><i class="bi bi-person me-2"></i>My Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                            <?php endif; ?>
                            <li><a class="dropdown-item text-danger" href="<?= base_url('logout') ?>"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid wrapper">
        <div class="row">
            <!-- Sidebar -->
            <?php 
                if (isset($_SESSION['user_role'])) {
                    if ($_SESSION['user_role'] === 'admin') {
                        require_once __DIR__ . '/admin_sidebar.php';
                    } else {
                        require_once __DIR__ . '/employee_sidebar.php';
                    }
                }
            ?>

            <!-- Main Content Area -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                
                <!-- Flash Messages -->
                <div class="mt-3">
                    <?php $flash = get_flash(); if ($flash): ?>
                        <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : 'success' ?> alert-dismissible fade show">
                            <?= $flash['message'] ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                </div>
