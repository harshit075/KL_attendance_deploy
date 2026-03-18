<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Work From Home (WFH) Requests</h1>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Employee</th>
                        <th>Duration</th>
                        <th>Reason</th>
                        <th>Applied On</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($requests)): ?>
                        <tr><td colspan="5" class="text-center py-4 text-muted">No WFH requests found.</td></tr>
                    <?php else: ?>
                        <?php foreach($requests as $req): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded-circle p-2 me-3 d-flex justify-content-center align-items-center border" style="width: 40px; height: 40px;">
                                            <i class="bi bi-person text-secondary"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold"><?= escape($req['first_name'] . ' ' . $req['last_name']) ?></div>
                                            <div class="text-muted small"><?= escape($req['designation'] ?? 'Employee') ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="fw-bold">
                                    <?php if($req['start_date'] == $req['end_date']): ?>
                                        <?= date('M j, Y', strtotime($req['start_date'])) ?>
                                    <?php else: ?>
                                        <div class="small"><?= date('M j, Y', strtotime($req['start_date'])) ?> <br>to<br> <?= date('M j, Y', strtotime($req['end_date'])) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 200px;" title="<?= escape($req['reason']) ?>">
                                        <?= escape($req['reason']) ?>
                                    </div>
                                </td>
                                <td class="text-muted small">
                                    <?= date('M j, H:i', strtotime($req['created_at'])) ?>
                                    <?php if($req['status'] !== 'pending'): ?>
                                    <br><span class="badge <?= $req['status'] == 'approved' ? 'bg-success' : 'bg-danger' ?> mt-1"><?= ucfirst(escape($req['status'])) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <?php if($req['status'] === 'pending'): ?>
                                    <form action="<?= base_url('admin/wfh-requests/action') ?>" method="POST" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                                        <input type="hidden" name="request_id" value="<?= $req['id'] ?>">
                                        
                                        <div class="input-group input-group-sm mb-2 justify-content-end">
                                            <input type="text" name="admin_remark" class="form-control form-control-sm" placeholder="Optional remark..." style="max-width: 150px;">
                                        </div>
                                        <div>
                                            <button type="submit" name="action" value="approve" class="btn btn-sm btn-success" data-bs-toggle="tooltip" title="Approve WFH">
                                                <i class="bi bi-check-lg"></i> Approve
                                            </button>
                                            <button type="submit" name="action" value="reject" class="btn btn-sm btn-outline-danger ms-1" data-bs-toggle="tooltip" title="Reject WFH">
                                                <i class="bi bi-x-lg"></i> Reject
                                            </button>
                                        </div>
                                    </form>
                                    <?php else: ?>
                                        <span class="text-muted fst-italic small">Processed<br><?= escape($req['admin_remark']) ?></span>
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
