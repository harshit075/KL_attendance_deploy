<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Attendance Logs & History</h1>
</div>

<div class="row mb-4">
    <div class="col-12">
        <label class="form-label fw-bold">Select Employee to view their timeline:</label>
        <form action="" method="GET" class="d-flex gap-2" style="max-width: 400px;">
            <select name="emp_id" class="form-select" onchange="this.form.submit()">
                <option value="">-- Choose Employee --</option>
                <?php foreach($employees as $emp): ?>
                    <option value="<?= $emp['id'] ?>" <?= ($selectedEmp == $emp['id']) ? 'selected' : '' ?>>
                        <?= escape($emp['first_name'] . ' ' . $emp['last_name']) ?> (<?= escape($emp['email']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if($selectedEmp): ?>
                <a href="<?= base_url('admin/attendance/logs') ?>" class="btn btn-outline-secondary">Clear</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<?php if($selectedEmp): ?>
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Action Date/Time</th>
                        <th>Attendance Target Date</th>
                        <th>Action Performed</th>
                        <th>Resulting Status</th>
                        <th>Performed By</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($logs)): ?>
                        <tr><td colspan="5" class="text-center py-4 text-muted">No logs found for this employee.</td></tr>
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
                                    <?= escape($log['performed_by_fname'] . ' ' . $log['performed_by_lname']) ?>
                                    <span class="badge bg-light text-dark border ms-1"><?= ucfirst($log['performed_by_role']) ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php elseif(empty($employees)): ?>
    <div class="alert alert-warning">No employees found in the system.</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
