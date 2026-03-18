<?php

class EmployeeController extends Controller {

    public function __construct() {
        AuthMiddleware::isEmployee();
    }

    public function dashboard() {
        $empModel = new Employee();
        $employee = $empModel->findByUserId($_SESSION['user_id']);
        
        $attendanceModel = new Attendance();
        $todayStatus = $attendanceModel->checkTodayStatus($employee['id']);

        // Quick Stats
        $db = Database::getInstance();
        $firstDayOfMonth = date('Y-m-01');
        $stmt = $db->prepare("SELECT SUM(working_hours) as total_hours, 
                              COUNT(CASE WHEN status = 'Present' THEN 1 END) as present_days,
                              COUNT(CASE WHEN status = 'Half Day' THEN 1 END) as half_days,
                              COUNT(CASE WHEN status = 'Absent' THEN 1 END) as absent_days
                              FROM attendance 
                              WHERE employee_id = ? AND date >= ?");
        $stmt->execute([$employee['id'], $firstDayOfMonth]);
        $stats = $stmt->fetch();

        // Calculate Weekly Hours for Chart
        $stmtWeekly = $db->prepare("SELECT date, working_hours FROM attendance WHERE employee_id = ? AND date >= ?");
        $stmtWeekly->execute([$employee['id'], $firstDayOfMonth]);
        $recordsWeekly = $stmtWeekly->fetchAll();

        $weeklyHours = [0, 0, 0, 0]; // Week 1, 2, 3, 4
        foreach ($recordsWeekly as $rec) {
            $day = (int)date('d', strtotime($rec['date']));
            $weekIndex = min(3, (int)(($day - 1) / 7)); // 0, 1, 2, 3
            $weeklyHours[$weekIndex] += (float)$rec['working_hours'];
        }

        // Check if there's any active setting for IP restriction
        $settingModel = new Setting();
        $settings = $settingModel->getAllMapped();
        $ipRestricted = false;
        if (($settings['ip_restriction_enabled'] ?? '0') == '1') {
            $allowed = explode(',', $settings['allowed_ips'] ?? '');
            $allowed = array_map('trim', $allowed);
            // Use X-Forwarded-For on shared hosts (like InfinityFree) where REMOTE_ADDR is the proxy IP
            $clientIp = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['HTTP_X_REAL_IP'] ?? $_SERVER['REMOTE_ADDR'];
            $clientIp = trim(explode(',', $clientIp)[0]); // Take the first IP if multiple are chained
            if (!in_array($clientIp, $allowed)) {
                $ipRestricted = true;
            }
        }

        // Fetch Active Announcements for the notice board
        $annModel = new Announcement();
        $announcements = $annModel->getActive();

        // Fetch calendar events: holidays + employee's approved leaves + approved WFH
        $holidayModel = new Holiday();
        $holidays = $holidayModel->getAll();

        // Approved leaves for this employee
        $stmtLeaves = $db->prepare(
            "SELECT start_date, end_date, leave_type FROM leave_requests 
             WHERE employee_id = ? AND status = 'approved'"
        );
        $stmtLeaves->execute([$employee['id']]);
        $approvedLeaves = $stmtLeaves->fetchAll();

        // Approved WFH for this employee
        $stmtWfh = $db->prepare(
            "SELECT start_date, end_date, reason FROM wfh_requests 
             WHERE employee_id = ? AND status = 'approved'"
        );
        $stmtWfh->execute([$employee['id']]);
        $approvedWfh = $stmtWfh->fetchAll();

        $this->view('employee/dashboard', [
            'title' => 'Employee Dashboard',
            'employee' => $employee,
            'todayStatus' => $todayStatus,
            'stats' => $stats,
            'weeklyHours' => $weeklyHours,
            'ipRestricted' => $ipRestricted,
            'announcements' => $announcements,
            'holidays' => $holidays,
            'approvedLeaves' => $approvedLeaves,
            'approvedWfh' => $approvedWfh
        ]);
    }

    public function checkIn() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/employee/dashboard');
        }

        $empModel = new Employee();
        $employee = $empModel->findByUserId($_SESSION['user_id']);
        $today = date('Y-m-d');

        // Check if employee has an approved WFH request for today
        $wfhModel = new WfhRequest();
        $isWfhApproved = $wfhModel->isApprovedForDate($employee['id'], $today);
        $workMode = $isWfhApproved ? 'Home' : 'Office';

        // Enforce IP Restriction ONLY if not working from home
        if (!$isWfhApproved) {
            $settingModel = new Setting();
            $settings = $settingModel->getAllMapped();
            if (($settings['ip_restriction_enabled'] ?? '0') == '1') {
                $allowed = explode(',', $settings['allowed_ips'] ?? '');
                $allowed = array_map('trim', $allowed);
                // Use X-Forwarded-For on shared hosts (like InfinityFree) where REMOTE_ADDR is the proxy IP
                $clientIp = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['HTTP_X_REAL_IP'] ?? $_SERVER['REMOTE_ADDR'];
                $clientIp = trim(explode(',', $clientIp)[0]); // Take the first IP if multiple are chained
                
                // Allow if checking in from a whitelisted IP
                if (!in_array($clientIp, $allowed)) {
                    if(isset($_POST['ajax'])) {
                        $this->jsonResponse(['success' => false, 'message' => 'Check-in restricted from this IP: ' . $clientIp]);
                    }
                    set_flash('error', 'You must be on the office network to check in. Your IP: ' . escape($clientIp));
                    $this->redirect('/employee/dashboard');
                    return;
                }
            }
        }
        
        $attendanceModel = new Attendance();
        $todayStatus = $attendanceModel->checkTodayStatus($employee['id']);

        if (!$todayStatus) {
            $db = Database::getInstance();
            $stmt = $db->prepare("INSERT INTO attendance (employee_id, date, check_in, status, work_mode) VALUES (?, ?, ?, 'Pending', ?)");
            $time = date('H:i:s');
            
            if ($stmt->execute([$employee['id'], $today, $time, $workMode])) {
                // Log Check In Action
                $logModel = new AttendanceLog();
                $logMessage = $isWfhApproved ? 'Employee Checked In (WFH)' : 'Employee Checked In';
                $logModel->logAction($employee['id'], $today, $logMessage, 'Pending', $_SESSION['user_id']);

                if(isset($_POST['ajax'])) {
                    $this->jsonResponse(['success' => true, 'message' => 'Checked in successfully']);
                }
                set_flash('success', 'Checked in successfully at ' . $time . ($isWfhApproved ? ' (Work From Home)' : ''));
            } else {
                if(isset($_POST['ajax'])) {
                    $this->jsonResponse(['success' => false, 'message' => 'Failed to check in']);
                }
                set_flash('error', 'Failed to check in.');
            }
        } else {
            if(isset($_POST['ajax'])) {
                $this->jsonResponse(['success' => false, 'message' => 'Already checked in today']);
            }
        }
        $this->redirect('/employee/dashboard');
    }

    public function checkOut() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/employee/dashboard');
        }

        $empModel = new Employee();
        $employee = $empModel->findByUserId($_SESSION['user_id']);
        
        $attendanceModel = new Attendance();
        $todayStatus = $attendanceModel->checkTodayStatus($employee['id']);

        if ($todayStatus && empty($todayStatus['check_out'])) {
            $time = date('H:i:s');
            
            // Calculate working hours
            $in = strtotime($todayStatus['check_in']);
            $out = strtotime($time);
            $hours = round(($out - $in) / 3600, 2);

            // Determine status based on settings
            $settingModel = new Setting();
            $settings = $settingModel->getAllMapped();
            $minFull = (float)($settings['min_hours_full_day'] ?? 8);
            $minHalf = (float)($settings['min_hours_half_day'] ?? 4);

            $status = 'Present';
            if ($hours < $minHalf) $status = 'Absent';
            elseif ($hours < $minFull) $status = 'Half Day';

            $db = Database::getInstance();
            $stmt = $db->prepare("UPDATE attendance SET check_out = ?, working_hours = ?, status = ? WHERE id = ?");
            
            if ($stmt->execute([$time, $hours, $status, $todayStatus['id']])) {
                // Log Check Out Action
                $logModel = new AttendanceLog();
                $todayDate = date('Y-m-d');
                $logModel->logAction($employee['id'], $todayDate, 'Employee Checked Out', $status, $_SESSION['user_id']);

                if(isset($_POST['ajax'])) {
                    $this->jsonResponse(['success' => true, 'message' => 'Checked out successfully']);
                }
                set_flash('success', 'Checked out successfully. You worked for ' . $hours . ' hours.');
            } else {
                 if(isset($_POST['ajax'])) {
                    $this->jsonResponse(['success' => false, 'message' => 'Failed to check out']);
                }
                set_flash('error', 'Failed to check out.');
            }
        } else {
             if(isset($_POST['ajax'])) {
                $this->jsonResponse(['success' => false, 'message' => 'Cannot check out. Action invalid.']);
            }
        }
        $this->redirect('/employee/dashboard');
    }

    public function history() {
        $empModel = new Employee();
        $employee = $empModel->findByUserId($_SESSION['user_id']);
        
        $attendanceModel = new Attendance();
        $records = $attendanceModel->getEmployeeAttendance($employee['id'], 30);

        $this->view('employee/history', [
            'title' => 'My Attendance History',
            'records' => $records
        ]);
    }

    public function attendanceLogs() {
        $empModel = new Employee();
        $employee = $empModel->findByUserId($_SESSION['user_id']);
        
        $logModel = new AttendanceLog();
        $logs = $logModel->getLogsForEmployee($employee['id']);

        $this->view('employee/attendance_logs', [
            'title' => 'My Attendance Audit Logs',
            'logs' => $logs
        ]);
    }

    public function leaves() {
        $empModel = new Employee();
        $employee = $empModel->findByUserId($_SESSION['user_id']);
        
        $leaveModel = new LeaveRequest();
        $leaves = $leaveModel->getEmployeeRequests($employee['id']);

        $this->view('employee/leaves', [
            'title' => 'Leave Applications',
            'leaves' => $leaves
        ]);
    }

    public function applyLeave() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/employee/leaves');
        }

        verify_csrf_token($_POST['csrf_token'] ?? '');

        // Validation
        $startDate = $_POST['start_date'] ?? '';
        $endDate = $_POST['end_date'] ?? '';
        $type = $_POST['leave_type'] ?? '';
        $reason = trim($_POST['reason'] ?? '');

        if(empty($startDate) || empty($endDate) || empty($type) || empty($reason)) {
            set_flash('error', 'All fields are required.');
            $this->redirect('/employee/leaves');
        }

        if(strtotime($endDate) < strtotime($startDate)) {
            set_flash('error', 'End date cannot be earlier than start date.');
            $this->redirect('/employee/leaves');
        }

        $empModel = new Employee();
        $employee = $empModel->findByUserId($_SESSION['user_id']);

        $leaveModel = new LeaveRequest();
        if($leaveModel->create($employee['id'], $startDate, $endDate, $type, $reason)) {
            set_flash('success', 'Leave application submitted successfully.');
        } else {
            set_flash('error', 'Failed to submit application.');
        }

        $this->redirect('/employee/leaves');
    }

    public function wfh() {
        $empModel = new Employee();
        $employee = $empModel->findByUserId($_SESSION['user_id']);
        
        $wfhModel = new WfhRequest();
        $requests = $wfhModel->getEmployeeRequests($employee['id']);

        $this->view('employee/wfh', [
            'title' => 'Work From Home Requests',
            'requests' => $requests
        ]);
    }

    public function applyWfh() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/employee/wfh');
        }

        verify_csrf_token($_POST['csrf_token'] ?? '');

        $startDate = $_POST['start_date'] ?? '';
        $endDate = $_POST['end_date'] ?? '';
        $reason = trim($_POST['reason'] ?? '');

        if(empty($startDate) || empty($endDate) || empty($reason)) {
            set_flash('error', 'All fields are required.');
            $this->redirect('/employee/wfh');
        }

        if(strtotime($endDate) < strtotime($startDate)) {
            set_flash('error', 'End date cannot be earlier than start date.');
            $this->redirect('/employee/wfh');
        }

        $empModel = new Employee();
        $employee = $empModel->findByUserId($_SESSION['user_id']);

        $wfhModel = new WfhRequest();
        if($wfhModel->create($employee['id'], $startDate, $endDate, $reason)) {
            set_flash('success', 'WFH application submitted successfully.');
        } else {
            set_flash('error', 'Failed to submit WFH application.');
        }

        $this->redirect('/employee/wfh');
    }

    public function requestCorrection() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/employee/attendance/history');
        }
        verify_csrf_token($_POST['csrf_token'] ?? '');

        $empModel = new Employee();
        $employee = $empModel->findByUserId($_SESSION['user_id']);
        
        $date = $_POST['date'] ?? '';
        $reqCheckin = $_POST['requested_checkin'] ?? null;
        $reqCheckout = $_POST['requested_checkout'] ?? null;
        $reason = trim($_POST['reason'] ?? '');

        if(empty($date) || empty($reason)) {
            set_flash('error', 'Date and reason are required.');
            $this->redirect('/employee/attendance/history');
        }

        // Check if an attendance record already exists for this date
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT id FROM attendance WHERE employee_id = ? AND date = ? LIMIT 1");
        $stmt->execute([$employee['id'], $date]);
        $existing = $stmt->fetchColumn();

        $reqStmt = $db->prepare("INSERT INTO attendance_requests (employee_id, attendance_id, date, requested_checkin, requested_checkout, reason) VALUES (?, ?, ?, ?, ?, ?)");
        if($reqStmt->execute([
            $employee['id'],
            $existing ?: null,
            $date,
            $reqCheckin,
            $reqCheckout,
            $reason
        ])) {
            set_flash('success', 'Correction request submitted. Admin will review it shortly.');
        } else {
            set_flash('error', 'Failed to submit request.');
        }
        
        $this->redirect('/employee/attendance/history');
    }

    public function profile() {
        $empModel = new Employee();
        $employee = $empModel->findByUserId($_SESSION['user_id']);

        $this->view('employee/profile', [
            'title' => 'My Profile',
            'employee' => $employee
        ]);
    }

    public function requestProfileUpdate() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/employee/profile');
        }
        verify_csrf_token($_POST['csrf_token'] ?? '');

        $empModel = new Employee();
        $employee = $empModel->findByUserId($_SESSION['user_id']);

        $phone = trim($_POST['phone'] ?? '');
        
        if ($phone === $employee['phone']) {
            set_flash('error', 'No changes detected.');
            $this->redirect('/employee/profile');
        }

        $requestedData = ['phone' => $phone];

        $profileReqModel = new ProfileRequest();
        if ($profileReqModel->create($employee['id'], $requestedData)) {
            set_flash('success', 'Profile update request submitted to Admin.');
        } else {
            set_flash('error', 'Failed to submit profile update request.');
        }

        $this->redirect('/employee/profile');
    }
}
