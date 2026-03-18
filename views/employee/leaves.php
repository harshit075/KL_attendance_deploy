<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Leave Applications</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#applyLeaveModal">
            <i class="bi bi-plus-lg"></i> Apply for Leave
        </button>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Leave Duration</th>
                        <th>Leave Type</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Applied On</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($leaves)): ?>
                        <tr><td colspan="5" class="text-center py-4 text-muted">No leave applications found.</td></tr>
                    <?php else: ?>
                        <?php foreach($leaves as $leave): ?>
                            <tr>
                                <td class="ps-4 fw-bold">
                                    <?php if($leave['start_date'] == $leave['end_date']): ?>
                                        <?= date('M j, Y', strtotime($leave['start_date'])) ?>
                                    <?php else: ?>
                                        <?= date('M j', strtotime($leave['start_date'])) ?> to <?= date('M j, Y', strtotime($leave['end_date'])) ?>
                                    <?php endif; ?>
                                </td>
                                <td><?= escape($leave['leave_type']) ?></td>
                                <td><?= escape($leave['reason']) ?></td>
                                <td>
                                    <?php 
                                        $bg = 'bg-secondary';
                                        if($leave['status'] == 'approved') $bg = 'bg-success';
                                        if($leave['status'] == 'rejected') $bg = 'bg-danger';
                                        if($leave['status'] == 'pending') $bg = 'bg-warning text-dark';
                                    ?>
                                    <span class="badge <?= $bg ?>"><?= ucfirst(escape($leave['status'])) ?></span>
                                    <?php if($leave['status'] !== 'pending' && !empty($leave['admin_remark'])): ?>
                                        <div class="small text-muted mt-1 fst-italic"><i class="bi bi-chat-left-text me-1"></i><?= escape($leave['admin_remark']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-muted small"><?= date('M j, Y H:i', strtotime($leave['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Apply Leave Modal -->
<div class="modal fade" id="applyLeaveModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold">Apply for Leave</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('employee/leaves/apply') ?>" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label text-muted small text-uppercase">From Date</label>
                            <input type="date" class="form-control" name="start_date" required min="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="col-6">
                            <label class="form-label text-muted small text-uppercase">To Date</label>
                            <input type="date" class="form-control" name="end_date" required min="<?= date('Y-m-d') ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small text-uppercase">Leave Type</label>
                        <select class="form-select" name="leave_type" required>
                            <option value="Full Day Leave">Full Day Leave</option>
                            <option value="Half Day Leave">Half Day Leave</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small text-uppercase">Reason</label>
                        <textarea class="form-control" name="reason" rows="3" required placeholder="Why are you taking leave?"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">Submit Application</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
