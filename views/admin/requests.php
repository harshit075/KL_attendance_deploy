<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Correction Requests</h1>
    <span class="badge bg-warning text-dark fs-6"><?= count($requests) ?> Pending</span>
</div>

<div class="row">
    <?php if(empty($requests)): ?>
        <div class="col-12 text-center py-5">
            <div class="text-muted mb-3"><i class="bi bi-check-circle display-1 text-success opacity-50"></i></div>
            <h4 class="fw-light">All caught up!</h4>
            <p class="text-muted">There are no pending attendance correction requests.</p>
        </div>
    <?php else: ?>
        <?php foreach($requests as $req): ?>
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-person-circle fs-4 text-primary me-2"></i>
                            <div>
                                <h6 class="mb-0 fw-bold"><?= escape($req['first_name'] . ' ' . $req['last_name']) ?></h6>
                                <small class="text-muted">Submitted on <?= date('M j, Y H:i', strtotime($req['created_at'])) ?></small>
                            </div>
                        </div>
                        <span class="badge bg-warning text-dark">Pending</span>
                    </div>
                    <div class="card-body">
                        <h6 class="border-bottom pb-2 mb-3">Target Date: <span class="fw-bold text-primary"><?= date('l, F j, Y', strtotime($req['date'])) ?></span></h6>
                        
                        <div class="row text-center mb-3">
                            <div class="col-6 border-end">
                                <div class="text-muted small text-uppercase mb-1">Old Record</div>
                                <div><span class="badge bg-light text-dark border">In: <?= $req['old_checkin'] ?: '--:--' ?></span></div>
                                <div class="mt-1"><span class="badge bg-light text-dark border">Out: <?= $req['old_checkout'] ?: '--:--' ?></span></div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted small text-uppercase mb-1">Requested Change</div>
                                <div><span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">In: <?= $req['requested_checkin'] ?: '--:--' ?></span></div>
                                <div class="mt-1"><span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25">Out: <?= $req['requested_checkout'] ?: '--:--' ?></span></div>
                            </div>
                        </div>

                        <div class="p-3 bg-light rounded border border-warning border-opacity-25">
                            <div class="fw-bold small mb-1"><i class="bi bi-chat-quote me-1"></i> Employee Reason:</div>
                            <p class="mb-0 text-muted fst-italic">"<?= escape($req['reason']) ?>"</p>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-top-0 d-flex gap-2">
                        <form action="<?= base_url('admin/requests/action') ?>" method="POST" class="flex-grow-1">
                            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                            <input type="hidden" name="request_id" value="<?= $req['id'] ?>">
                            <input type="hidden" name="action" value="approve">
                            <button type="submit" class="btn btn-success w-100"><i class="bi bi-check-lg me-1"></i> Approve & Update</button>
                        </form>
                        <form action="<?= base_url('admin/requests/action') ?>" method="POST" class="flex-grow-1">
                            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                            <input type="hidden" name="request_id" value="<?= $req['id'] ?>">
                            <input type="hidden" name="action" value="reject">
                            <button type="submit" class="btn btn-outline-danger w-100"><i class="bi bi-x-lg me-1"></i> Reject</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
