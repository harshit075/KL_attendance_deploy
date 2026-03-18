<?php require_once __DIR__ . '/../partials/header.php'; ?>

<!-- Include FullCalendar CSS & JS -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Manage Holidays</h1>
    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addHolidayModal">
        <i class="bi bi-plus-circle me-1"></i> Add Holiday
    </button>
</div>

<div class="row">
    <!-- Calendar View -->
    <div class="col-lg-8 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body p-4">
                <div id="holidayCalendar"></div>
            </div>
        </div>
    </div>

    <!-- List View -->
    <div class="col-lg-4 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Upcoming Holidays</h6>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    <?php 
                    $upcomingHolidays = array_filter($holidays, function($h) {
                        return strtotime($h['holiday_date']) >= strtotime('today');
                    });
                    
                    if (empty($upcomingHolidays)): ?>
                        <li class="list-group-item text-muted text-center py-4">No upcoming holidays scheduled.</li>
                    <?php else: ?>
                        <?php foreach($upcomingHolidays as $holiday): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <div>
                                    <div class="fw-bold text-dark"><?= escape($holiday['name']) ?></div>
                                    <div class="small text-muted"><i class="bi bi-calendar-event me-1"></i><?= date('F j, Y (l)', strtotime($holiday['holiday_date'])) ?></div>
                                </div>
                                <form action="<?= base_url('admin/holidays/delete') ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this holiday?');">
                                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                                    <input type="hidden" name="id" value="<?= $holiday['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger border-0"><i class="bi bi-trash"></i></button>
                                </form>
                            </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Add Holiday Modal -->
<div class="modal fade" id="addHolidayModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold">Add New Holiday</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/holidays/add') ?>" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Holiday Name *</label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g. Christmas Day">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Date *</label>
                        <input type="date" name="holiday_date" class="form-control" id="modalHolidayDate" required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Holiday</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Collect holiday events from PHP
    var holidayEvents = [
        <?php foreach($holidays as $holiday): ?>
        {
            title: '<?= escape(addslashes($holiday['name'])) ?>',
            start: '<?= $holiday['holiday_date'] ?>',
            allDay: true,
            display: 'background',
            backgroundColor: '#ffc107' // Warning yellow for holidays
        },
        {
            title: '<?= escape(addslashes($holiday['name'])) ?>',
            start: '<?= $holiday['holiday_date'] ?>',
            allDay: true
        },
        <?php endforeach; ?>
    ];

    var calendarEl = document.getElementById('holidayCalendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,dayGridYear' // allow switching to year view if needed
        },
        themeSystem: 'bootstrap5',
        events: holidayEvents,
        height: 'auto',
        dateClick: function(info) {
            // When user clicks a date on the calendar, open the Add modal with that date pre-filled
            document.getElementById('modalHolidayDate').value = info.dateStr;
            var myModal = new bootstrap.Modal(document.getElementById('addHolidayModal'));
            myModal.show();
        }
    });
    calendar.render();
});
</script>

<style>
/* Custom styling to make the fullcalendar look better with the Bootstrap 5 theme */
.fc-theme-standard .fc-scrollgrid { border: 1px solid #e2e8f0; border-radius: 0.5rem; overflow: hidden; }
.fc .fc-toolbar-title { font-size: 1.25rem; font-weight: 600; color: #1e293b; }
.fc .fc-button-primary { background-color: #f8f9fa; border-color: #e2e8f0; color: #475569; }
.fc .fc-button-primary:hover { background-color: #e2e8f0; border-color: #cbd5e1; color: #1e293b; }
.fc .fc-button-primary:disabled { background-color: #f8f9fa; border-color: #e2e8f0; color: #94a3b8; }
.fc .fc-button-primary:not(:disabled):active, .fc .fc-button-primary:not(:disabled).fc-button-active { background-color: #e2e8f0; border-color: #cbd5e1; color: #1e293b; }
.fc-daygrid-day-number { color: #475569; font-weight: 500; text-decoration: none; padding: 8px; }
.fc-daygrid-event { border-radius: 4px; padding: 2px 4px; font-size: 0.8rem; font-weight: 500; border: none; background-color: rgba(13, 110, 253, 0.1); color: #0d6efd; margin-top: 2px; }
.fc-day-today { background-color: rgba(13, 110, 253, 0.03) !important; }
.fc-bg-event { opacity: 0.15 !important; }
</style>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
