/**
 * Global JavaScript for Kadel Labs Attendance System
 */

document.addEventListener('DOMContentLoaded', function () {

    // Auto-hide flash alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert-dismissible');
    if (alerts.length > 0) {
        setTimeout(() => {
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    }

    // Live clock for dashboard (24-hour format)
    const clockElement = document.getElementById('live-clock');
    if (clockElement) {
        // Clear any existing interval to avoid duplicates
        if (window._clockInterval) clearInterval(window._clockInterval);
        window._clockInterval = setInterval(() => {
            const now = new Date();
            const h = String(now.getHours()).padStart(2, '0');
            const m = String(now.getMinutes()).padStart(2, '0');
            const s = String(now.getSeconds()).padStart(2, '0');
            clockElement.textContent = h + ':' + m + ':' + s;
        }, 1000);
    }
});

/**
 * Handle Employee AJAX Check-In/Out
 */
function markAttendance(type) {
    const btn = document.getElementById('btn-' + type);
    const originalText = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Processing...';
    btn.disabled = true;

    // Use dynamic BASE_URL from window (injected via PHP in footer)
    const baseUrl = window.BASE_URL.replace(/\/$/, "");
    const url = baseUrl + '/employee/attendance/' + type;

    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'ajax=1'
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload(); // Reload to show updated status
            } else {
                alert(data.message || 'Error occurred');
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        })
        .catch(err => {
            console.error(err);
            alert('Server connection failed.');
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
}
