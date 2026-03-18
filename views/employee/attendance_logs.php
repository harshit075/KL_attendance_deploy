<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">My Attendance Audit Logs</h1>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <p class="text-muted mb-0 small">This log tracks every action taken regarding your attendance, including your own check-ins and edits made by the administration.</p>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Date/Time Performed</th>
                        <th>Target Date</th>
                        <th>Action Log</th>
                        <th>Resulting Status</th>
                        <th>Performed By</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($logs)): ?>
                        <tr><td colspan="5" class="text-center py-4 text-muted">No audit logs found.</td></tr>
                    <?php else: ?>
                        <?php foreach($logs as $log): ?>
                            <tr>
                                <td class="ps-4 text-muted small"><?= date('M j, Y H:i:s', strtotime($log['created_at'])) ?></td>
                                <td class="fw-bold text-primary"><?= date('M j, Y', strtotime($log['attendance_date'])) ?></td>
                                <td><?= escape($log['action']) ?></td>
                                <td>
                                    <?php 
                                        $bg = 'bg-secondary';
                                        if($log['status'] == 'Present') $bg = 'bg-success';
                                        if($log['status'] == 'Absent') $bg = 'bg-danger';
                                        if($log['status'] == 'Half Day') $bg = 'bg-warning text-dark';
                                    ?>
                                    <span class="badge <?= $bg ?>"><?= escape($log['status']) ?></span>
                                </td>
                                <td>
                                    <?php if($log['performed_by_role'] === 'admin'): ?>
                                        <span class="badge bg-dark">System Admin</span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-dark border">You</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
