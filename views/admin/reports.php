<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Attendance Reports</h1>
</div>

<div class="card shadow-sm border-0 mb-4 bg-light">
    <div class="card-body">
        <form action="<?= base_url('admin/reports') ?>" method="GET" class="row align-items-end g-3" id="reportFilterForm">
            <div class="col-md-3">
                <label class="form-label text-muted small text-uppercase">Start Date</label>
                <input type="date" name="start_date" id="inputStartDate" class="form-control" value="<?= escape($startDate) ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label text-muted small text-uppercase">End Date</label>
                <input type="date" name="end_date" id="inputEndDate" class="form-control" value="<?= escape($endDate) ?>" required>
            </div>
            <div class="col-md-3">
                <button type="submit" id="generateBtn" class="btn btn-primary w-100">
                    <i class="bi bi-search me-1"></i> Generate View
                </button>
            </div>
            <div class="col-md-3">
                <button type="button" class="btn btn-outline-success w-100" onclick="submitExport()">
                    <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export to CSV
                </button>
            </div>
        </form>

        <!-- Hidden form for CSV export — dates are synced via JS before submit -->
        <form id="exportForm" action="<?= base_url('admin/reports/generate') ?>" method="POST" style="display: none;">
            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
            <input type="hidden" name="start_date" id="exportStartDate" value="<?= escape($startDate) ?>">
            <input type="hidden" name="end_date" id="exportEndDate" value="<?= escape($endDate) ?>">
            <input type="hidden" name="format" value="csv">
        </form>
    </div>
</div>

<script>
// Sync export form dates with input values before submitting
function submitExport() {
    document.getElementById('exportStartDate').value = document.getElementById('inputStartDate').value;
    document.getElementById('exportEndDate').value   = document.getElementById('inputEndDate').value;
    document.getElementById('exportForm').submit();
}

// Show loading spinner on Generate View click
document.getElementById('reportFilterForm').addEventListener('submit', function() {
    var btn = document.getElementById('generateBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status"></span> Loading...';
});
</script>


<!-- Summary Metrics Table -->
<div class="card shadow-sm border-0 mb-4 border-top border-primary border-3">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <div>
            <h6 class="mb-0 fw-bold">Aggregated Attendance Summary</h6>
            <span class="small text-muted">Total Working Days (excluding weekends/holidays): <strong><?= $expectedWorkingDays ?> days</strong> | Holidays: <strong><?= $holidaysCount ?></strong></span>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Employee</th>
                        <th>Department</th>
                        <th class="text-success text-center">Present</th>
                        <th class="text-warning text-center">Half Day</th>
                        <th class="text-danger text-center">Absent</th>
                        <th class="text-center">Total Hours</th>
                        <th class="text-end pe-4">Attendance %</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($summary)): ?>
                        <tr><td colspan="7" class="text-center py-4 text-muted">No employees found.</td></tr>
                    <?php else: ?>
                        <?php foreach($summary as $emp): 
                            $totalTracked = $emp['present'] + $emp['half_day'] + $emp['absent'];
                            $expected = $expectedWorkingDays > 0 ? $expectedWorkingDays : 1;
                            $percentage = round(($emp['present'] + ($emp['half_day'] * 0.5)) / $expected * 100, 1);
                            if ($percentage > 100) $percentage = 100;
                        ?>
                            <tr>
                                <td class="ps-4 fw-medium"><?= escape($emp['name']) ?></td>
                                <td><?= escape($emp['department']) ?></td>
                                <td class="text-center fw-bold text-success"><?= $emp['present'] ?></td>
                                <td class="text-center fw-bold text-warning"><?= $emp['half_day'] ?></td>
                                <td class="text-center fw-bold text-danger"><?= $emp['absent'] ?></td>
                                <td class="text-center"><?= format_hours($emp['total_hours']) ?></td>
                                <td class="text-end pe-4">
                                    <div class="d-flex align-items-center justify-content-end">
                                        <span class="me-2 fw-medium"><?= $percentage ?>%</span>
                                        <div class="progress" style="width: 50px; height: 6px;">
                                            <div class="progress-bar <?= $percentage >= 80 ? 'bg-success' : ($percentage >= 50 ? 'bg-warning' : 'bg-danger') ?>" role="progressbar" style="width: <?= $percentage ?>%"></div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">Report Results (<?= count($records) ?> records)</h6>
        <span class="text-muted small">Showing data from <?= date('M j, Y', strtotime($startDate)) ?> to <?= date('M j, Y', strtotime($endDate)) ?></span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 align-middle">
                <thead class="table-dark text-light">
                    <tr>
                        <th class="ps-4">Date</th>
                        <th>Employee</th>
                        <th>Department</th>
                        <th>Check-In</th>
                        <th>Check-Out</th>
                        <th>Hours</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($records)): ?>
                        <tr><td colspan="7" class="text-center py-5 text-muted">No attendance data found for the selected date range.</td></tr>
                    <?php else: ?>
                        <?php foreach($records as $rec): ?>
                            <tr>
                                <td class="ps-4 text-nowrap"><?= date('M j, Y', strtotime($rec['date'])) ?></td>
                                <td class="fw-medium"><?= escape($rec['first_name'] . ' ' . $rec['last_name']) ?></td>
                                <td><?= escape($rec['department_name'] ?: 'N/A') ?></td>
                                <td><?= $rec['check_in'] ?></td>
                                <td><?= $rec['check_out'] ?? '<span class="text-muted">--:--:--</span>' ?></td>
                                <td class="fw-bold"><?= $rec['working_hours'] ? format_hours($rec['working_hours']) : '-' ?></td>
                                <td>
                                    <?php 
                                    $color = 'secondary';
                                    if($rec['status'] == 'Present') $color = 'success';
                                    if($rec['status'] == 'Half Day') $color = 'warning';
                                    if($rec['status'] == 'Absent') $color = 'danger';
                                    ?>
                                    <span class="badge bg-<?= $color ?>"><?= $rec['status'] ?></span>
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
