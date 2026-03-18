<?php require_once __DIR__ . '/../partials/header.php'; ?>

<!-- FullCalendar -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>

<?php if (!empty($announcements)): ?>
<div class="mb-3">
    <?php foreach($announcements as $ann): ?>
    <div class="alert alert-warning alert-dismissible fade show d-flex align-items-start shadow-sm border-0" role="alert" style="border-left: 4px solid #ffc107 !important;">
        <i class="bi bi-megaphone-fill fs-5 me-3 mt-1 text-warning"></i>
        <div>
            <strong><?= escape($ann['title']) ?></strong>
            <div class="small mt-1"><?= nl2br(escape($ann['message'])) ?></div>
            <div class="text-muted" style="font-size: 0.75rem; margin-top: 4px;"><i class="bi bi-clock me-1"></i><?= date('M j, Y', strtotime($ann['created_at'])) ?></div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-3">
    <h1 class="h3 fw-bold mb-0 text-dark">Welcome, <?= escape($employee['first_name']) ?>!</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <button type="button" class="btn btn-outline-secondary shadow-sm bg-white">
            <i class="bi bi-calendar3 me-1"></i> <?= date('F j, Y') ?>
        </button>
    </div>
</div>

<!-- Tabs -->
<ul class="nav nav-tabs mb-4" id="dashboardTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview" type="button" role="tab">
            <i class="bi bi-speedometer2 me-1"></i> Overview
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="calendar-tab" data-bs-toggle="tab" data-bs-target="#calendar" type="button" role="tab">
            <i class="bi bi-calendar2-range me-1"></i> Calendar & Holidays
        </button>
    </li>
</ul>

<div class="tab-content" id="dashboardTabContent">

<!-- ====== OVERVIEW TAB ====== -->
<div class="tab-pane fade show active" id="overview" role="tabpanel">
    <div class="row mb-4">
        <div class="col-md-5 mb-4 mb-md-0">
            <!-- Action Card -->
            <div class="card shadow-sm border-0 h-100 text-center py-4 rounded-4" style="background: linear-gradient(135deg, #ffffff 0%, #f1f3f5 100%);">
                <div class="card-body d-flex flex-column justify-content-center align-items-center">
                    
                    <h5 class="fw-bold text-muted text-uppercase tracking-wide small mb-3">Today's Attendance</h5>
                    
                    <h1 class="display-3 mb-4 fw-bold text-primary tracking-tight" id="live-clock">--:--:--</h1>

                    <?php if($ipRestricted): ?>
                        <div class="alert alert-danger w-100 rounded-3 shadow-sm"><i class="bi bi-shield-x me-2 fs-5"></i>You are not on the office network. Check-in is disabled.</div>
                    <?php else: ?>
                        <?php if(!$todayStatus): ?>
                            <div class="text-muted mb-4 fw-medium">You are currently <span class="badge bg-secondary px-3 py-2 rounded-pill shadow-sm">Not Checked In</span></div>
                            <button id="btn-checkin" class="btn btn-success btn-lg px-5 py-3 rounded-pill fw-bold shadow hover-transform transition-all" onclick="markAttendance('checkin')" style="background: linear-gradient(135deg, #2a9d8f 0%, #20776b 100%); border:none;">
                                <i class="bi bi-box-arrow-in-right fs-4 me-2"></i> Mark Check-In
                            </button>
                        <?php elseif(empty($todayStatus['check_out'])): ?>
                            <div class="text-muted mb-3 fw-medium">
                                You checked in at <span class="fw-bold text-dark fs-5 ml-1"><?= $todayStatus['check_in'] ?></span>
                            </div>
                            <div class="d-inline-flex align-items-center px-4 py-2 border border-success border-2 rounded-pill text-success fw-bold mb-4 bg-success bg-opacity-10 shadow-sm">
                                <span class="spinner-grow spinner-grow-sm me-2" role="status" aria-hidden="true"></span> Working...
                            </div>
                            <br>
                            <button id="btn-checkout" class="btn btn-danger btn-lg px-5 py-3 rounded-pill fw-bold shadow hover-transform transition-all" onclick="markAttendance('checkout')" style="background: linear-gradient(135deg, #e63946 0%, #bd2531 100%); border:none;">
                                <i class="bi bi-box-arrow-right fs-4 me-2"></i> Mark Check-Out
                            </button>
                        <?php else: ?>
                            <div class="text-success mb-2">
                                <i class="bi bi-check-circle-fill display-2 text-success" style="opacity: 0.85;"></i>
                            </div>
                            <h4 class="text-success fw-bold mt-2">Day Completed</h4>
                            <p class="text-muted fw-medium">You checked out at <span class="fw-bold text-dark"><?= $todayStatus['check_out'] ?></span></p>
                            
                            <div class="d-flex justify-content-center gap-3 mt-3 w-100 px-3">
                                <div class="bg-white p-3 rounded-4 shadow-sm border-0 flex-fill">
                                    <div class="small text-muted text-uppercase fw-bold tracking-wide mb-1">Total Hours</div>
                                    <div class="fs-3 fw-bold text-dark"><?= format_hours($todayStatus['working_hours']) ?></div>
                                </div>
                                <div class="bg-white p-3 rounded-4 shadow-sm border-0 flex-fill">
                                    <div class="small text-muted text-uppercase fw-bold tracking-wide mb-1">Status</div>
                                    <div class="fs-4 fw-bold text-primary pt-1"><?= $todayStatus['status'] ?></div>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>

                </div>
            </div>
        </div>

        <div class="col-md-7">
            <!-- Personal Monthly Stats -->
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between">
                    <h6 class="mb-0 fw-bold">This Month's Overview</h6>
                    <span class="badge bg-primary text-white"><?= date('F Y') ?></span>
                </div>
                <div class="card-body">
                    <div class="row text-center mb-4">
                        <div class="col-6 col-sm-3 mb-3">
                            <div class="p-3 border rounded bg-light">
                                <h3 class="fw-bold text-primary mb-0"><?= $stats['present_days'] ?? 0 ?></h3>
                                <small class="text-muted text-uppercase fw-bold">Present</small>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3 mb-3">
                            <div class="p-3 border rounded bg-light">
                                <h3 class="fw-bold text-warning mb-0"><?= $stats['half_days'] ?? 0 ?></h3>
                                <small class="text-muted text-uppercase fw-bold">Half Days</small>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3 mb-3">
                            <div class="p-3 border rounded bg-light">
                                <h3 class="fw-bold text-danger mb-0"><?= $stats['absent_days'] ?? 0 ?></h3>
                                <small class="text-muted text-uppercase fw-bold">Absent</small>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3 mb-3">
                            <div class="p-3 border rounded bg-light">
                                <h3 class="fw-bold text-success mb-0"><?= format_hours($stats['total_hours'] ?? 0) ?></h3>
                                <small class="text-muted text-uppercase fw-bold">Total Hrs</small>
                            </div>
                        </div>
                    </div>
                    <div class="pt-2 border-top">
                        <canvas id="monthlyChart" height="100"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ====== CALENDAR TAB ====== -->
<div class="tab-pane fade" id="calendar" role="tabpanel">
    <div class="row">
        <div class="col-lg-9">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <div id="employeeCalendar"></div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 mt-4 mt-lg-0">
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-white fw-bold py-3">Legend</div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-2"><span class="rounded me-2" style="width:14px;height:14px;background:#ffc107;display:inline-block;"></span><small>Public Holiday</small></div>
                    <div class="d-flex align-items-center mb-2"><span class="rounded me-2" style="width:14px;height:14px;background:#0d6efd;display:inline-block;"></span><small>Approved Leave</small></div>
                    <div class="d-flex align-items-center"><span class="rounded me-2" style="width:14px;height:14px;background:#0dcaf0;display:inline-block;"></span><small>Approved WFH</small></div>
                </div>
            </div>

            <!-- Upcoming Holidays list -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold py-3">Upcoming Holidays</div>
                <ul class="list-group list-group-flush">
                    <?php 
                    $upcomingH = array_filter($holidays ?? [], fn($h) => strtotime($h['holiday_date']) >= strtotime('today'));
                    if (empty($upcomingH)): ?>
                        <li class="list-group-item text-muted text-center small py-3">No upcoming holidays 🎉</li>
                    <?php else: ?>
                        <?php foreach(array_slice($upcomingH, 0, 6) as $h): ?>
                        <li class="list-group-item py-2">
                            <div class="fw-medium small"><?= escape($h['name']) ?></div>
                            <div class="text-muted" style="font-size: 0.75rem;"><?= date('D, M j', strtotime($h['holiday_date'])) ?></div>
                        </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

</div><!-- end tab-content -->

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Live clock
    function updateClock() {
        const now = new Date();
        const h = String(now.getHours()).padStart(2,'0');
        const m = String(now.getMinutes()).padStart(2,'0');
        const s = String(now.getSeconds()).padStart(2,'0');
        const el = document.getElementById('live-clock');
        if (el) el.textContent = h + ':' + m + ':' + s;
    }
    // NOTE: Clock is handled by main.js to avoid duplicate intervals

    // Monthly chart
    const ctx = document.getElementById('monthlyChart');
    if (ctx) {
        new Chart(ctx.getContext('2d'), {
            type: 'bar',
            data: {
                labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                datasets: [{ label: 'Hours Worked', data: <?= json_encode($weeklyHours) ?>, backgroundColor: 'rgba(13, 110, 253, 0.5)', borderColor: 'rgba(13, 110, 253, 1)', borderWidth: 1, borderRadius: 4 }]
            },
            options: { responsive: true, scales: { y: { beginAtZero: true } } }
        });
    }

    // Build FullCalendar events
    var calEvents = [];

    // Holidays
    <?php foreach($holidays ?? [] as $h): ?>
    calEvents.push({ title: '🎉 <?= addslashes(escape($h['name'])) ?>', start: '<?= $h['holiday_date'] ?>', allDay: true, backgroundColor: '#ffc107', borderColor: '#e6a800', textColor: '#333' });
    <?php endforeach; ?>

    // Approved Leaves
    <?php foreach($approvedLeaves ?? [] as $l): ?>
    calEvents.push({ title: '✈️ Leave (<?= addslashes(escape($l['leave_type'] ?? '')) ?>)', start: '<?= $l['start_date'] ?>', end: '<?= date('Y-m-d', strtotime($l['end_date'] . ' +1 day')) ?>', allDay: true, backgroundColor: '#0d6efd', borderColor: '#0b5ed7' });
    <?php endforeach; ?>

    // Approved WFH
    <?php foreach($approvedWfh ?? [] as $w): ?>
    calEvents.push({ title: '🏠 WFH', start: '<?= $w['start_date'] ?>', end: '<?= date('Y-m-d', strtotime($w['end_date'] . ' +1 day')) ?>', allDay: true, backgroundColor: '#0dcaf0', borderColor: '#0aa2c0', textColor: '#333' });
    <?php endforeach; ?>

    // Init calendar (only when the tab is first shown to avoid rendering issues)
    var calendarEl = document.getElementById('employeeCalendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,listMonth' },
        events: calEvents,
        height: 'auto',
        listDayFormat: { weekday: 'long' }
    });

    document.getElementById('calendar-tab').addEventListener('shown.bs.tab', function() {
        calendar.render();
    });
});
</script>

<style>
.fc .fc-button-primary { background-color: #f8f9fa; border-color: #dee2e6; color: #495057; }
.fc .fc-button-primary:hover, .fc .fc-button-primary:not(:disabled):active, .fc .fc-button-primary:not(:disabled).fc-button-active { background-color: #0d6efd; border-color: #0d6efd; color: #fff; }
.fc .fc-toolbar-title { font-size: 1.1rem; font-weight: 600; }
.nav-tabs .nav-link { color: #6c757d; font-weight: 500; }
.nav-tabs .nav-link.active { color: #0d6efd; font-weight: 600; }
</style>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>



