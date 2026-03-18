<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Profile Update Requests</h1>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Employee</th>
                        <th>Email</th>
                        <th>Requested Changes</th>
                        <th>Date Submitted</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($requests)): ?>
                        <tr><td colspan="5" class="text-center py-4 text-muted">No pending profile update requests.</td></tr>
                    <?php else: ?>
                        <?php foreach($requests as $req): 
                            $changes = json_decode($req['requested_data'], true);
                        ?>
                            <tr>
                                <td class="ps-4 fw-bold"><?= escape($req['first_name'] . ' ' . $req['last_name']) ?></td>
                                <td><?= escape($req['email']) ?></td>
                                <td>
                                    <?php if(isset($changes['phone'])): ?>
                                        <span class="badge bg-warning text-dark"><i class="bi bi-telephone me-1"></i> Phone: <?= escape($changes['phone']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-muted"><small><?= date('M j, Y H:i', strtotime($req['created_at'])) ?></small></td>
                                <td class="text-end pe-4">
                                    <form action="<?= base_url('admin/profile-requests/action') ?>" method="POST" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                                        <input type="hidden" name="request_id" value="<?= $req['id'] ?>">
                                        
                                        <button type="submit" name="action" value="approve" class="btn btn-sm btn-success me-1" title="Approve Changes" onsubmit="return confirm('Approve these changes?');">
                                            <i class="bi bi-check-circle"></i> Approve
                                        </button>
                                        <button type="submit" name="action" value="reject" class="btn btn-sm btn-danger" title="Reject Changes" onsubmit="return confirm('Reject these changes?');">
                                            <i class="bi bi-x-circle"></i> Reject
                                        </button>
                                    </form>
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
