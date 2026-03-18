<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-4">
    <h1 class="h3 fw-bold mb-0 text-dark">Dashboard Overview</h1>
    <div class="btn-toolbar mb-2 mb-md-0 gap-2">
        <a href="<?= base_url('admin/reports') ?>" class="btn btn-primary shadow-sm">
            <i class="bi bi-cloud-download me-1"></i> Export Report
        </a>
        <button type="button" class="btn btn-outline-secondary shadow-sm bg-white">
            <i class="bi bi-calendar3 me-1"></i> <?= date('F j, Y') ?>
        </button>
    </div>
</div>

<!-- Stats Row -->
<div class="row">
    <div class="col-6 col-md-3 mb-4">
        <div class="card stat-card bg-primary text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">Total Employees</h6>
                        <h2 class="mb-0"><?= $totalEmployees ?></h2>
                    </div>
                    <i class="bi bi-people stat-icon"></i>
                </div>
            </div>
            <a href="<?= base_url('admin/employees') ?>" class="card-footer text-white text-decoration-none d-flex justify-content-between align-items-center">
                <span class="small">View Details</span>
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
    
    <div class="col-6 col-md-3 mb-4">
        <div class="card stat-card bg-success text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">Present Today</h6>
                        <h2 class="mb-0"><?= $presentToday ?></h2>
                    </div>
                    <i class="bi bi-calendar-check stat-icon"></i>
                </div>
            </div>
            <a href="<?= base_url('admin/attendance?status=Present,Half Day,Pending') ?>" class="card-footer text-white text-decoration-none d-flex justify-content-between align-items-center">
                <span class="small">View Details</span>
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
    
    <div class="col-6 col-md-3 mb-4">
        <div class="card stat-card bg-danger text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">Absent Today</h6>
                        <h2 class="mb-0"><?= $absentToday ?></h2>
                    </div>
                    <i class="bi bi-calendar-x stat-icon"></i>
                </div>
            </div>
             <a href="<?= base_url('admin/attendance?status=Absent') ?>" class="card-footer text-white text-decoration-none d-flex justify-content-between align-items-center">
                <span class="small">View Details</span>
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
    
    <div class="col-6 col-md-3 mb-4">
        <div class="card stat-card bg-warning text-dark h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">Pending Requests</h6>
                        <h2 class="mb-0"><?= $pendingRequests ?></h2>
                    </div>
                    <i class="bi bi-envelope-exclamation stat-icon"></i>
                </div>
            </div>
             <a href="<?= base_url('admin/requests') ?>" class="card-footer text-dark text-decoration-none d-flex justify-content-between align-items-center">
                <span class="small">Review Requests</span>
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Today's Activity Table -->
    <div class="col-md-8">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold">Recent Check-ins Today</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Employee</th>
                                <th>Check In</th>
                                <th>Check Out</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentActivity)): ?>
                                <tr><td colspan="4" class="text-center py-3">No activity yet today.</td></tr>
                            <?php else: ?>
                                <?php foreach($recentActivity as $act): ?>
                                    <tr>
                                        <td class="ps-4 fw-medium"><?= escape($act['first_name'] . ' ' . $act['last_name']) ?></td>
                                        <td><span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25"><i class="bi bi-box-arrow-in-right me-1"></i> <?= $act['check_in'] ?></span></td>
                                        <td>
                                            <?php if($act['check_out']): ?>
                                                <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25"><i class="bi bi-box-arrow-right me-1"></i> <?= $act['check_out'] ?></span>
                                            <?php else: ?>
                                                <span class="text-muted small">Working...</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php 
                                            $color = 'secondary';
                                            if($act['status'] == 'Present') $color = 'success';
                                            if($act['status'] == 'Half Day') $color = 'warning';
                                            if($act['status'] == 'Absent') $color = 'danger';
                                            ?>
                                            <span class="badge bg-<?= $color ?>"><?= $act['status'] ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Time Widget -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-primary text-white text-center py-5 h-100 rounded-4" style="background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%) !important;">
            <div class="card-body d-flex flex-column justify-content-center align-items-center">
                <div class="bg-white bg-opacity-25 rounded-circle p-3 mb-4 d-inline-flex">
                    <i class="bi bi-clock-history display-5"></i>
                </div>
                <h5 class="fw-light text-white-50 text-uppercase tracking-wide small mb-2">Live Server Time</h5>
                <h1 id="live-clock" class="fw-bold display-4 mb-1 tracking-tight">Loading...</h1>
                <p class="mt-2 mb-0 text-white-50"><i class="bi bi-calendar-event me-2"></i><?= date('l, F jS, Y') ?></p>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
