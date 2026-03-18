<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">My Attendance History</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#correctionModal">
            <i class="bi bi-pencil-square me-1"></i> Request Correction
        </button>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Date</th>
                        <th>Check-In</th>
                        <th>Check-Out</th>
                        <th>Total Hours</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($records)): ?>
                        <tr><td colspan="5" class="text-center py-5 text-muted">No attendance history found.</td></tr>
                    <?php else: ?>
                        <?php foreach($records as $rec): ?>
                            <tr>
                                <td class="ps-4 fw-medium text-nowrap"><?= date('l, M j, Y', strtotime($rec['date'])) ?></td>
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
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Correction Request Modal -->
<div class="modal fade" id="correctionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold">Request Attendance Correction</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('employee/requests/add') ?>" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                    
                    <div class="alert alert-info py-2 small">
                        <i class="bi bi-info-circle me-1"></i> Use this form if you forgot to check-in/out or encountered an error.
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Date of Issue *</label>
                        <input type="date" name="date" class="form-control" required max="<?= date('Y-m-d') ?>">
                    </div>

                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label fw-medium">Correct Check-In</label>
                            <input type="time" name="requested_checkin" class="form-control">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-medium">Correct Check-Out</label>
                            <input type="time" name="requested_checkout" class="form-control">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Reason for Correction *</label>
                        <textarea name="reason" class="form-control" rows="3" required placeholder="E.g. Forgot to clock out before leaving"></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Submit Request</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
