<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">My Profile</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editProfileModal">
            <i class="bi bi-pencil-square me-1"></i> Request Edit
        </button>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm border-0 text-center pt-4 pb-3">
            <div class="mx-auto bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm mb-3" style="width: 100px; height: 100px; font-size: 2.5rem;">
                <?= strtoupper(substr($employee['first_name'], 0, 1) . substr($employee['last_name'], 0, 1)) ?>
            </div>
            <h4 class="fw-bold mb-1"><?= escape($employee['first_name'] . ' ' . $employee['last_name']) ?></h4>
            <p class="text-muted mb-3"><?= escape($employee['designation'] ?: 'Employee') ?></p>
            
            <div class="d-flex justify-content-center gap-2 mb-2">
                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 py-2 px-3">
                    <i class="bi bi-building me-1"></i> <?= escape($employee['department_name'] ?: 'No Department') ?>
                </span>
            </div>
            <div class="text-muted small mt-2">
                Member since <?= date('F Y', strtotime($employee['join_date'])) ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold">Personal Information</h6>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-3 text-muted fw-medium">Full Name</div>
                    <div class="col-sm-9"><?= escape($employee['first_name'] . ' ' . $employee['last_name']) ?></div>
                </div>
                <hr class="text-muted opacity-25">
                <div class="row mb-3">
                    <div class="col-sm-3 text-muted fw-medium">Email / Login ID</div>
                    <div class="col-sm-9"><?= escape($employee['email']) ?></div>
                </div>
                <hr class="text-muted opacity-25">
                <div class="row mb-3">
                    <div class="col-sm-3 text-muted fw-medium">Phone Number</div>
                    <div class="col-sm-9"><?= escape($employee['phone'] ?: 'Not Provided') ?></div>
                </div>
                <hr class="text-muted opacity-25">
                <div class="row mb-3">
                    <div class="col-sm-3 text-muted fw-medium">Account Role</div>
                    <div class="col-sm-9"><span class="badge bg-secondary"><?= ucfirst($employee['role'] ?? 'Employee') ?></span></div>
                </div>

                <div class="alert alert-light border mt-4 text-muted small">
                    <i class="bi bi-info-circle me-1"></i>
                    To update your personal information like Phone Number, click "Request Edit" at the top. For other changes, contact HR.
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Profile Request Modal -->
<div class="modal fade" id="editProfileModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold">Request Profile Update</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('employee/profile/request') ?>" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Phone Number</label>
                        <input type="text" name="phone" class="form-control" value="<?= escape($employee['phone'] ?? '') ?>" placeholder="Enter new phone number">
                        <div class="form-text">Your request will be sent to the Admin for approval before it is updated.</div>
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
