<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <div>
        <h1 class="h2 mb-0">Notice Board</h1>
        <span class="text-muted small">Manage announcements shown to all employees on their dashboard.</span>
    </div>
    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addAnnouncementModal">
        <i class="bi bi-plus-circle me-1"></i> New Announcement
    </button>
</div>

<?php if (empty($announcements)): ?>
    <div class="card shadow-sm border-0 text-center py-5">
        <div class="card-body">
            <i class="bi bi-megaphone display-4 text-muted opacity-50"></i>
            <p class="text-muted mt-3">No announcements yet. Post one to let your team know!</p>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAnnouncementModal">Post First Announcement</button>
        </div>
    </div>
<?php else: ?>
    <div class="row row-cols-1 row-cols-md-2 g-4">
        <?php foreach($announcements as $ann): ?>
            <div class="col">
                <div class="card shadow-sm border-0 h-100 <?= !$ann['is_active'] ? 'opacity-50' : '' ?>">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title fw-bold mb-0"><?= escape($ann['title']) ?></h5>
                            <span class="badge <?= $ann['is_active'] ? 'bg-success' : 'bg-secondary' ?> ms-2">
                                <?= $ann['is_active'] ? 'Active' : 'Hidden' ?>
                            </span>
                        </div>
                        <p class="card-text text-muted"><?= nl2br(escape($ann['message'])) ?></p>
                    </div>
                    <div class="card-footer bg-white d-flex justify-content-between align-items-center border-top-0 pt-0">
                        <small class="text-muted"><i class="bi bi-clock me-1"></i><?= date('M j, Y, g:i a', strtotime($ann['created_at'])) ?></small>
                        <div class="d-flex gap-2">
                            <!-- Toggle active -->
                            <form action="<?= base_url('admin/announcements/toggle') ?>" method="POST" class="d-inline">
                                <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                                <input type="hidden" name="id" value="<?= $ann['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-secondary border-0" title="<?= $ann['is_active'] ? 'Hide' : 'Show' ?>">
                                    <i class="bi <?= $ann['is_active'] ? 'bi-eye-slash' : 'bi-eye' ?>"></i>
                                    <?= $ann['is_active'] ? 'Hide' : 'Show' ?>
                                </button>
                            </form>
                            <!-- Delete -->
                            <form action="<?= base_url('admin/announcements/delete') ?>" method="POST" class="d-inline" onsubmit="return confirm('Delete this announcement?');">
                                <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                                <input type="hidden" name="id" value="<?= $ann['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger border-0"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Add Announcement Modal -->
<div class="modal fade" id="addAnnouncementModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold">Post New Announcement</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/announcements/add') ?>" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                    <div class="mb-3">
                        <label class="form-label fw-medium">Title *</label>
                        <input type="text" name="title" class="form-control" required placeholder="e.g. Office closes early this Friday">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Message *</label>
                        <textarea name="message" class="form-control" rows="4" required placeholder="Write the full announcement here..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-megaphone me-1"></i> Post Announcement</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
