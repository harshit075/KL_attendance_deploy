<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Work From Home (WFH) Requests</h1>
    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#applyWfhModal">
        <i class="bi bi-plus-circle me-1"></i> Apply for WFH
    </button>
</div>

<!-- Apply WFH Modal -->
<div class="modal fade" id="applyWfhModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold">Apply for WFH</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('employee/wfh/apply') ?>" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Start Date *</label>
                            <input type="date" name="start_date" class="form-control" required min="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">End Date *</label>
                            <input type="date" name="end_date" class="form-control" required min="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="form-text mt-2">For a single day WFH, select the same start and end date.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Reason for WFH *</label>
                        <textarea name="reason" rows="3" class="form-control" required placeholder="Please provide a valid reason..."></textarea>
                    </div>
                    <div class="alert alert-info py-2 small mb-0">
                        <i class="bi bi-info-circle me-1"></i> Once approved, you will be able to check-in from any network on the approved dates.
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Submit Application</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold">My WFH Request History</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Dates</th>
                        <th>Reason</th>
                        <th>Applied On</th>
                        <th>Admin Remark</th>
                        <th class="text-end pe-4">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($requests)): ?>
                        <tr><td colspan="5" class="text-center py-4 text-muted">You haven't applied for any WFH yet.</td></tr>
                    <?php else: ?>
                        <?php foreach($requests as $req): ?>
                            <tr>
                                <td class="ps-4 fw-medium text-nowrap">
                                    <?php if($req['start_date'] == $req['end_date']): ?>
                                        <?= date('d M, Y', strtotime($req['start_date'])) ?>
                                    <?php else: ?>
                                        <?= date('d M', strtotime($req['start_date'])) ?> - <?= date('d M, Y', strtotime($req['end_date'])) ?>
                                        <br><small class="text-muted"><?php 
                                            $days = (strtotime($req['end_date']) - strtotime($req['start_date'])) / (60 * 60 * 24) + 1;
                                            echo $days . ' Days'; 
                                        ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 250px;" title="<?= escape($req['reason']) ?>">
                                        <?= escape($req['reason']) ?>
                                    </div>
                                </td>
                                <td class="text-muted small"><?= date('d M Y, h:i A', strtotime($req['created_at'])) ?></td>
                                <td>
                                    <?php if(!empty($req['admin_remark'])): ?>
                                        <i class="bi bi-chat-text text-primary" data-bs-toggle="tooltip" title="<?= escape($req['admin_remark']) ?>" style="cursor:help;"></i>
                                        <span class="small text-muted ms-1"><?= escape(substr($req['admin_remark'], 0, 20)) ?>...</span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <?php if($req['status'] === 'pending'): ?>
                                        <span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split me-1"></i>Pending</span>
                                    <?php elseif($req['status'] === 'approved'): ?>
                                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Approved</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Rejected</span>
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })
});
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
