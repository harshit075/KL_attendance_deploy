<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Attendance Records</h1>
    <div class="btn-toolbar mb-2 mb-md-0 gap-2">
        <form action="<?= base_url('admin/attendance') ?>" method="GET" class="d-flex" id="attendanceFilterForm">
            <input type="date" name="date" class="form-control form-control-sm me-2" value="<?= escape($filterDate) ?>" onchange="this.form.submit()">
            <button type="submit" id="filterBtn" class="btn btn-sm btn-outline-primary" onclick="this.innerHTML='<span class=\'spinner-border spinner-border-sm\'></span>'; this.disabled=true; this.form.submit();">
                <i class="bi bi-filter"></i> Filter
            </button>
        </form>
        <a href="<?= base_url('admin/attendance/export') ?>?date=<?= escape($filterDate) ?>" class="btn btn-sm btn-outline-success">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export CSV
        </a>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Employee</th>
                        <th>Department</th>
                        <th>Check-In</th>
                        <th>Check-Out</th>
                        <th>Hours</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($records)): ?>
                        <tr><td colspan="7" class="text-center py-4 text-muted">No attendance records found for <?= date('F j, Y', strtotime($filterDate)) ?>.</td></tr>
                    <?php else: ?>
                        <?php foreach($records as $rec): ?>
                            <tr>
                                <td class="ps-4 fw-medium"><?= escape($rec['first_name'] . ' ' . $rec['last_name']) ?></td>
                                <td><?= escape($rec['department_name'] ?: 'N/A') ?></td>
                                <td>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">
                                        <i class="bi bi-box-arrow-in-right me-1"></i> <?= $rec['check_in'] ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if($rec['check_out']): ?>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25">
                                            <i class="bi bi-box-arrow-right me-1"></i> <?= $rec['check_out'] ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted small">--:--:--</span>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-bold"><?= $rec['working_hours'] ? format_hours($rec['working_hours']) : '-' ?></td>
                                <td>
                                    <?php 
                                    $color = 'secondary';
                                    if($rec['status'] == 'Present') $color = 'success';
                                    if($rec['status'] == 'Half Day') $color = 'warning';
                                    if($rec['status'] == 'Absent') $color = 'danger';
                                    ?>
                                    <span class="badge bg-<?= $color ?>"><?= $rec['status'] ?></span>
                                    <?php if(isset($rec['work_mode']) && $rec['work_mode'] === 'Home'): ?>
                                        <span class="badge bg-info text-dark ms-1"><i class="bi bi-house-laptop"></i> WFH</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                     <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal<?= $rec['id'] ?>" title="Edit Record"><i class="bi bi-pencil"></i></button>
                                </td>
                            </tr>

                            <!-- Edit Modal for this record -->
                            <div class="modal fade" id="editModal<?= $rec['id'] ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content border-0 shadow">
                                        <div class="modal-header bg-light">
                                            <h5 class="modal-title fw-bold">Edit Attendance Record</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="<?= base_url('admin/attendance/update') ?>" method="POST">
                                            <div class="modal-body">
                                                <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                                                <input type="hidden" name="attendance_id" value="<?= $rec['id'] ?>">
                                                <input type="hidden" name="employee_id" value="<?= $rec['employee_id'] ?>">
                                                <input type="hidden" name="record_date" value="<?= escape($rec['date']) ?>">
                                                <input type="hidden" name="filter_date" value="<?= escape($filterDate) ?>">
                                                <input type="hidden" name="status_filter" value="<?= isset($statusFilter) ? escape($statusFilter) : '' ?>">
                                                
                                                <p class="mb-3">Editing record for <strong><?= escape($rec['first_name'] . ' ' . $rec['last_name']) ?></strong> on <strong><?= date('M j, Y', strtotime($rec['date'])) ?></strong></p>

                                                <div class="row mb-3">
                                                    <div class="col-6">
                                                        <label class="form-label fw-medium">Check-In Time</label>
                                                        <input type="time" name="check_in" class="form-control" value="<?= ($rec['check_in'] === '--:--:--' || !$rec['check_in']) ? '' : $rec['check_in'] ?>" step="1" placeholder="Optional">
                                                    </div>
                                                    <div class="col-6">
                                                        <label class="form-label fw-medium">Check-Out Time</label>
                                                        <input type="time" name="check_out" class="form-control" value="<?= $rec['check_out'] ?>" step="1">
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-medium">Status *</label>
                                                    <select name="status" class="form-select" required>
                                                        <option value="Present" <?= $rec['status'] == 'Present' ? 'selected' : '' ?>>Present</option>
                                                        <option value="Half Day" <?= $rec['status'] == 'Half Day' ? 'selected' : '' ?>>Half Day</option>
                                                        <option value="Absent" <?= $rec['status'] == 'Absent' ? 'selected' : '' ?>>Absent</option>
                                                        <option value="Pending" <?= $rec['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary">Save Changes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
