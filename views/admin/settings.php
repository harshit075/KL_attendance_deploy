<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">System Settings</h1>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-sliders me-2"></i> Attendance Configuration</h6>
            </div>
            <div class="card-body">
                <form action="<?= base_url('admin/settings/update') ?>" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                    
                    <h6 class="mt-2 mb-3 border-bottom pb-2 text-primary">Office Timings</h6>
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small text-uppercase">Standard Check-In Time</label>
                            <input type="time" name="settings[office_start_time]" class="form-control" value="<?= escape($settings['office_start_time'] ?? '09:00:00') ?>" required step="1">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small text-uppercase">Standard Check-Out Time</label>
                            <input type="time" name="settings[office_end_time]" class="form-control" value="<?= escape($settings['office_end_time'] ?? '18:00:00') ?>" required step="1">
                        </div>
                    </div>

                    <h6 class="mt-4 mb-3 border-bottom pb-2 text-primary">Attendance Logic Thresholds</h6>
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small text-uppercase">Min. Hours for Full Day</label>
                            <div class="input-group">
                                <input type="number" name="settings[min_hours_full_day]" class="form-control" value="<?= escape($settings['min_hours_full_day'] ?? '8') ?>" required min="1" max="24" step="0.5">
                                <span class="input-group-text">Hours</span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small text-uppercase">Min. Hours for Half Day</label>
                            <div class="input-group">
                                <input type="number" name="settings[min_hours_half_day]" class="form-control" value="<?= escape($settings['min_hours_half_day'] ?? '4') ?>" required min="1" max="24" step="0.5">
                                <span class="input-group-text">Hours</span>
                            </div>
                            <div class="form-text">If working hours are below this, employee is marked Absent.</div>
                        </div>
                    </div>

                    <h6 class="mt-4 mb-3 border-bottom pb-2 text-primary">Security & Restrictions</h6>
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small text-uppercase">Enable IP Restriction</label>
                            <select name="settings[ip_restriction_enabled]" class="form-select">
                                <option value="1" <?= ($settings['ip_restriction_enabled'] ?? '') == '1' ? 'selected' : '' ?>>Enabled (Office Network Only)</option>
                                <option value="0" <?= ($settings['ip_restriction_enabled'] ?? '') == '0' ? 'selected' : '' ?>>Disabled (Allow Anywhere)</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small text-uppercase">Allowed Office IPs</label>
                            <input type="text" name="settings[allowed_ips]" class="form-control" value="<?= escape($settings['allowed_ips'] ?? '') ?>" placeholder="e.g. 192.168.1.1, 10.0.0.5">
                            <div class="form-text">Comma separated list of IPs. If empty and enabled, nobody can check-in.</div>
                        </div>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary py-2"><i class="bi bi-save me-1"></i> Save Configuration</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card shadow-sm border-0 border-top border-4 border-info bg-light">
            <div class="card-body">
                <h6 class="fw-bold"><i class="bi bi-info-circle me-1"></i> How Settings Work</h6>
                <p class="small text-muted mt-3">
                    <strong>Office Timings:</strong> Used as reference points on the dashboard and reports. Late check-ins can be flagged against the Standard Check-In Time.
                </p>
                <p class="small text-muted">
                    <strong>Logic Thresholds:</strong> Automatically calculates attendance status when an employee checks out. 
                    If they work 8+ hours, status is <em>Present</em>. If between 4 and 8 hours, it's a <em>Half Day</em>. Otherwise, <em>Absent</em>.
                </p>
                <p class="small text-muted mb-0">
                    <strong>IP Restrictions:</strong> Currently under development. When active, employees can only clock-in if connected to the company WiFi/Network defined in the allowed list.
                </p>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
