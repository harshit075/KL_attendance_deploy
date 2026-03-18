<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Manage Employees</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
            <i class="bi bi-person-plus me-1"></i> Add Employee
        </button>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Employee Name</th>
                        <th>Email / Role</th>
                        <th>Department</th>
                        <th>Designation</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($employees)): ?>
                        <tr><td colspan="6" class="text-center py-4 text-muted">No employees found.</td></tr>
                    <?php else: ?>
                        <?php foreach($employees as $emp): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <?= strtoupper(substr($emp['first_name'], 0, 1) . substr($emp['last_name'], 0, 1)) ?>
                                        </div>
                                        <div>
                                            <div class="fw-bold"><?= escape($emp['first_name'] . ' ' . $emp['last_name']) ?></div>
                                            <div class="text-muted small">Joined: <?= !empty($emp['join_date']) ? date('M Y', strtotime($emp['join_date'])) : 'Joined' ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div><?= escape($emp['email']) ?></div>
                                    <div class="badge bg-secondary opacity-75 mt-1"><?= ucfirst($emp['role'] ?? 'Employee') ?></div>
                                </td>
                                <td><?= escape($emp['department_name'] ?? 'Not Assigned') ?></td>
                                <td class="text-muted"><?= escape($emp['designation'] ?: '-') ?></td>
                                <td>
                                    <?php if(($emp['status'] ?? 'active') == 'active'): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editEmployeeModal" 
                                            onclick="populateEditModal(<?= htmlspecialchars(json_encode($emp)) ?>)" title="Edit Employee">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    
                                    <button class="btn btn-sm btn-outline-warning ms-1" data-bs-toggle="modal" data-bs-target="#changePasswordModal" 
                                            onclick="populatePasswordModal(<?= htmlspecialchars(json_encode($emp)) ?>)" title="Change Password">
                                        <i class="bi bi-key"></i>
                                    </button>
                                    
                                    <?php if($emp['user_id'] != $_SESSION['user_id']): ?>
                                        <form action="<?= base_url('admin/employees/delete') ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this employee?');" class="d-inline ms-1">
                                            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                                            <input type="hidden" name="user_id" value="<?= $emp['user_id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Employee"><i class="bi bi-trash"></i></button>
                                        </form>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-outline-secondary ms-1" disabled title="Cannot delete yourself"><i class="bi bi-trash"></i></button>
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

<!-- Add Employee Modal -->
<div class="modal fade" id="addEmployeeModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold">Add New Employee</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/employees/add') ?>" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                    
                    <h6 class="mb-3 border-bottom pb-2">Personal Information</h6>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">First Name *</label>
                            <input type="text" name="first_name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Last Name *</label>
                            <input type="text" name="last_name" class="form-control" required>
                        </div>
                    </div>
                    
                    <h6 class="mt-4 mb-3 border-bottom pb-2">Account Login</h6>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Email Address (Login ID) *</label>
                            <input type="email" name="email" class="form-control" required autocomplete="new-email">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Password *</label>
                            <input type="password" name="password" class="form-control" required autocomplete="new-password">
                        </div>
                    </div>

                    <h6 class="mt-4 mb-3 border-bottom pb-2">Company Role</h6>
                    <div class="row justify-content-center">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-medium">System Role</label>
                            <select name="role" class="form-select">
                                <option value="employee">Employee</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-medium">Department</label>
                            <select name="department_id" class="form-select">
                                <option value="">-- Select Department --</option>
                                <?php foreach($departments as $dept): ?>
                                    <option value="<?= $dept['id'] ?>"><?= escape($dept['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?php if(empty($departments)): ?>
                                <div class="form-text text-warning"><i class="bi bi-exclamation-triangle me-1"></i>No departments exist. <a href="<?= base_url('admin/departments') ?>">Create one here</a> first.</div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-medium">Designation</label>
                            <input type="text" name="designation" class="form-control" placeholder="e.g. Software Engineer">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Employee Account</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Employee Modal -->
<div class="modal fade" id="editEmployeeModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold">Edit Employee Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/employees/update') ?>" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                    <input type="hidden" name="employee_id" id="edit_emp_id">
                    <input type="hidden" name="user_id" id="edit_user_id">
                    
                    <h6 class="mb-3 border-bottom pb-2">Personal Information</h6>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">First Name *</label>
                            <input type="text" name="first_name" id="edit_first_name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Last Name *</label>
                            <input type="text" name="last_name" id="edit_last_name" class="form-control" required>
                        </div>
                    </div>
                    
                    <h6 class="mt-4 mb-3 border-bottom pb-2">Account Login</h6>
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label class="form-label fw-medium">Email Address (Login ID)</label>
                            <input type="email" name="email" id="edit_email" class="form-control" readonly disabled>
                            <div class="form-text">Emails cannot be changed to preserve history. Create a new account if needed.</div>
                        </div>
                    </div>

                    <h6 class="mt-4 mb-3 border-bottom pb-2">Company Role</h6>
                    <div class="row justify-content-center">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-medium">System Role</label>
                            <select name="role" id="edit_role" class="form-select">
                                <option value="employee">Employee</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-medium">Department</label>
                            <select name="department_id" id="edit_department_id" class="form-select">
                                <option value="">-- No Department --</option>
                                <?php foreach($departments as $dept): ?>
                                    <option value="<?= $dept['id'] ?>"><?= escape($dept['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-medium">Designation</label>
                            <input type="text" name="designation" id="edit_designation" class="form-control">
                        </div>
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

<!-- Change Password Modal -->
<div class="modal fade" id="changePasswordModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold">Change Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/employees/password') ?>" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                    <input type="hidden" name="user_id" id="password_user_id">
                    
                    <p class="mb-3 text-muted">Set a new password for <strong class="text-dark" id="password_emp_name"></strong></p>

                    <div class="mb-3">
                        <label class="form-label fw-medium">New Password *</label>
                        <input type="password" name="new_password" class="form-control" required minlength="6" placeholder="Enter new password (min 6 chars)">
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning text-dark fw-bold">Update Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function populateEditModal(employee) {
    document.getElementById('edit_emp_id').value = employee.id;
    document.getElementById('edit_user_id').value = employee.user_id;
    document.getElementById('edit_first_name').value = employee.first_name;
    document.getElementById('edit_last_name').value = employee.last_name;
    document.getElementById('edit_email').value = employee.email;
    document.getElementById('edit_role').value = employee.role;
    document.getElementById('edit_department_id').value = employee.department_id || '';
    document.getElementById('edit_designation').value = employee.designation;
}

function populatePasswordModal(employee) {
    document.getElementById('password_user_id').value = employee.user_id;
    document.getElementById('password_emp_name').textContent = employee.first_name + ' ' + employee.last_name;
}
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
