<?php

class AdminController extends Controller {

    public function __construct() {
        AuthMiddleware::isAdmin();
    }

    public function dashboard() {
        $db = Database::getInstance();
        $today = date('Y-m-d');

        // Total Employees (Exclude admins from the attendance pool)
        $stmt = $db->query("SELECT COUNT(*) FROM employees e JOIN users u ON e.user_id = u.id WHERE u.role = 'employee'");
        $totalEmployees = $stmt->fetchColumn();

        // Present Today (Anyone who has an attendance record today AND is not marked Absent)
        $stmt = $db->prepare("SELECT COUNT(DISTINCT employee_id) FROM attendance WHERE date = ? AND status != 'Absent'");
        $stmt->execute([$today]);
        $presentToday = $stmt->fetchColumn();
        
        // Absent (Total - Present)
        $absentToday = $totalEmployees - $presentToday;

        // Pending Correction Requests
        $stmt = $db->query("SELECT COUNT(*) FROM attendance_requests WHERE status = 'pending'");
        $pendingRequests = $stmt->fetchColumn();

        // Recent Activity (Last 5 attendances today)
        $stmt = $db->prepare("SELECT a.*, e.first_name, e.last_name 
                              FROM attendance a 
                              JOIN employees e ON a.employee_id = e.id 
                              WHERE a.date = ? 
                              ORDER BY a.check_in DESC LIMIT 5");
        $stmt->execute([$today]);
        $recentActivity = $stmt->fetchAll();

        $this->view('admin/dashboard', [
            'totalEmployees' => $totalEmployees,
            'presentToday' => $presentToday,
            'absentToday' => $absentToday,
            'pendingRequests' => $pendingRequests,
            'recentActivity' => $recentActivity,
            'title' => 'Admin Dashboard'
        ]);
    }
    
    public function employees() {
        $empModel = new Employee();
        $employees = $empModel->getFullDetails();
        
        $deptModel = new Department();
        $departments = $deptModel->all();

        $this->view('admin/employees', [
            'title' => 'Manage Employees',
            'employees' => $employees,
            'departments' => $departments
        ]);
    }

    public function addEmployee() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/employees');
        }
        verify_csrf_token($_POST['csrf_token'] ?? '');

        $firstName = trim($_POST['first_name'] ?? '');
        $lastName = trim($_POST['last_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $departmentId = $_POST['department_id'] ?? null;
        $designation = trim($_POST['designation'] ?? '');
        $role = $_POST['role'] ?? 'employee';

        if(empty($email) || empty($password) || empty($firstName) || empty($lastName)) {
            set_flash('error', 'Please fill all required fields.');
            $this->redirect('/admin/employees');
        }

        $userModel = new User();
        // Check if email exists
        if ($userModel->findByEmail($email)) {
            set_flash('error', 'Email already in use.');
            $this->redirect('/admin/employees');
        }

        try {
            $db = Database::getInstance();
            $db->beginTransaction();

            // Create User Account
            $userId = $userModel->create($email, $password, $role);

            // Create Employee Record
            $stmt = $db->prepare("INSERT INTO employees (user_id, department_id, first_name, last_name, designation, join_date) 
                                  VALUES (:user_id, :department_id, :first_name, :last_name, :designation, CURDATE())");
            $stmt->execute([
                'user_id' => $userId,
                'department_id' => empty($departmentId) ? null : $departmentId,
                'first_name' => $firstName,
                'last_name' => $lastName,
                'designation' => $designation
            ]);

            $db->commit();
            set_flash('success', 'Employee created successfully.');
        } catch(Exception $e) {
            $db->rollBack();
            set_flash('error', 'Failed to create employee: ' . $e->getMessage());
        }
        $this->redirect('/admin/employees');
    }

    public function updateEmployee() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/employees');
        }
        verify_csrf_token($_POST['csrf_token'] ?? '');

        $employeeId = $_POST['employee_id'] ?? null;
        $userId = $_POST['user_id'] ?? null;
        $firstName = trim($_POST['first_name'] ?? '');
        $lastName = trim($_POST['last_name'] ?? '');
        $departmentId = $_POST['department_id'] ?? null;
        $designation = trim($_POST['designation'] ?? '');
        $role = $_POST['role'] ?? 'employee';

        if(empty($employeeId) || empty($userId) || empty($firstName) || empty($lastName)) {
            set_flash('error', 'Please fill all required fields.');
            $this->redirect('/admin/employees');
        }

        try {
            $db = Database::getInstance();
            $db->beginTransaction();

            // Update User Role
            $stmt = $db->prepare("UPDATE users SET role = :role WHERE id = :id");
            $stmt->execute(['role' => $role, 'id' => $userId]);

            // Update Employee Record
            $stmt = $db->prepare("UPDATE employees SET department_id = :department_id, first_name = :first_name, last_name = :last_name, designation = :designation WHERE id = :id");
            $stmt->execute([
                'department_id' => empty($departmentId) ? null : $departmentId,
                'first_name' => $firstName,
                'last_name' => $lastName,
                'designation' => $designation,
                'id' => $employeeId
            ]);

            $db->commit();
            set_flash('success', 'Employee updated successfully.');
        } catch(Exception $e) {
            $db->rollBack();
            set_flash('error', 'Failed to update employee: ' . $e->getMessage());
        }
        
        $this->redirect('/admin/employees');
    }

    public function changePassword() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/employees');
        }
        verify_csrf_token($_POST['csrf_token'] ?? '');

        $userId = $_POST['user_id'] ?? null;
        $newPassword = $_POST['new_password'] ?? '';

        if(empty($userId) || empty($newPassword)) {
            set_flash('error', 'Please provide a new password.');
            $this->redirect('/admin/employees');
        }

        if (strlen($newPassword) < 6) {
            set_flash('error', 'Password must be at least 6 characters.');
            $this->redirect('/admin/employees');
        }

        $userModel = new User();
        try {
            if ($userModel->updatePassword($userId, $newPassword)) {
                set_flash('success', 'Password updated successfully.');
            } else {
                set_flash('error', 'Failed to update password.');
            }
        } catch (Exception $e) {
            set_flash('error', 'Failed to update password: ' . $e->getMessage());
        }
        $this->redirect('/admin/employees');
    }

    public function deleteEmployee() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/employees');
        }
        verify_csrf_token($_POST['csrf_token'] ?? '');
        
        $userId = $_POST['user_id'] ?? null;
        if($userId == $_SESSION['user_id']) {
            set_flash('error', 'You cannot delete yourself.');
            $this->redirect('/admin/employees');
        }

        $userModel = new User();
        try {
            if ($userModel->delete($userId)) {
                set_flash('success', 'Employee deleted successfully.');
            } else {
                set_flash('error', 'Failed to delete employee.');
            }
        } catch (Exception $e) {
            set_flash('error', 'Failed to delete employee: ' . $e->getMessage());
        }
        $this->redirect('/admin/employees');
    }
    
    public function departments() {
        $deptModel = new Department();
        $departments = $deptModel->all();
        $this->view('admin/departments', [
            'title' => 'Manage Departments',
            'departments' => $departments
        ]);
    }

    public function addDepartment() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/departments');
        }

        verify_csrf_token($_POST['csrf_token'] ?? '');

        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if (empty($name)) {
            set_flash('error', 'Department name is required.');
            $this->redirect('/admin/departments');
        }

        $deptModel = new Department();
        if ($deptModel->create($name, $description)) {
            set_flash('success', 'Department added successfully.');
        } else {
            set_flash('error', 'Error adding department. Name might already exist.');
        }

        $this->redirect('/admin/departments');
    }
    
    public function attendance() {
        $db = Database::getInstance();
        $date = $_GET['date'] ?? date('Y-m-d');
        $statusFilter = $_GET['status'] ?? null;

        // Fetch ALL employees with their attendance for the date via LEFT JOIN
        // Employees with no record get NULLs for attendance columns → treated as Absent
        $stmt = $db->prepare(
            "SELECT 
                e.id as employee_id,
                e.first_name,
                e.last_name,
                d.name as department_name,
                a.id as id,
                COALESCE(a.date, :date) as date,
                COALESCE(a.check_in, '--:--:--') as check_in,
                a.check_out,
                a.working_hours,
                a.work_mode,
                COALESCE(a.status, 'Absent') as status
            FROM employees e
            JOIN users u ON e.user_id = u.id
            LEFT JOIN departments d ON e.department_id = d.id
            LEFT JOIN attendance a ON a.employee_id = e.id AND a.date = :date2
            WHERE u.role = 'employee'
            ORDER BY e.first_name ASC, e.last_name ASC"
        );
        $stmt->execute(['date' => $date, 'date2' => $date]);
        $allRecords = $stmt->fetchAll();

        // Filter by status if provided (supports comma-separated statuses like Present,Half Day,Pending)
        if ($statusFilter) {
            $statusList = array_map('trim', explode(',', $statusFilter));
            $records = array_filter($allRecords, function($rec) use ($statusList) {
                return in_array($rec['status'], $statusList);
            });
            $records = array_values($records);
        } else {
            $records = $allRecords;
        }

        $this->view('admin/attendance', [
            'title' => 'Attendance Records',
            'records' => $records,
            'filterDate' => $date,
            'statusFilter' => $statusFilter
        ]);
    }

    public function updateAttendance() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/attendance');
        }
        verify_csrf_token($_POST['csrf_token'] ?? '');

        $id = !empty($_POST['attendance_id']) ? $_POST['attendance_id'] : null;
        $employeeId = $_POST['employee_id'] ?? null;
        $recordDate = $_POST['record_date'] ?? date('Y-m-d');
        $checkIn = $_POST['check_in'] ?? null;
        $checkOut = $_POST['check_out'] ?? null;
        $status = $_POST['status'] ?? null;

        if($status) {
            $db = Database::getInstance();
            
            // Calculate hours if both check-in and checkout are provided
            $hours = null;
            if (!empty($checkIn) && !empty($checkOut)) {
                $in = strtotime($checkIn);
                $out = strtotime($checkOut);
                if ($out > $in) {
                    $hours = round(($out - $in) / 3600, 2);
                }
            }
            $checkIn = !empty($checkIn) ? $checkIn : '00:00:00';
            $checkOut = !empty($checkOut) ? $checkOut : null;

            $logModel = new AttendanceLog();

            if ($id) {
                // UPDATE existing record
                $stmt = $db->prepare("UPDATE attendance SET check_in = ?, check_out = ?, working_hours = ?, status = ? WHERE id = ?");
                if ($stmt->execute([$checkIn, $checkOut, $hours, $status, $id])) {
                    // Determine employee ID from attendance record for audit log
                    $stmtEmp = $db->prepare("SELECT employee_id, date FROM attendance WHERE id = ?");
                    $stmtEmp->execute([$id]);
                    $attData = $stmtEmp->fetch();
                    $logModel->logAction($attData['employee_id'], $attData['date'], 'Admin Manually Updated Attendance', $status, $_SESSION['user_id']);
                    set_flash('success', 'Attendance record updated.');
                } else {
                    set_flash('error', 'Failed to update record.');
                }
            } else if ($employeeId) {
                // No attendance record exists — INSERT a new one for this absent employee
                $stmt = $db->prepare("INSERT INTO attendance (employee_id, date, check_in, check_out, working_hours, status) VALUES (?, ?, ?, ?, ?, ?)");
                if ($stmt->execute([$employeeId, $recordDate, $checkIn, $checkOut, $hours, $status])) {
                    $logModel->logAction($employeeId, $recordDate, 'Admin Manually Added Attendance', $status, $_SESSION['user_id']);
                    set_flash('success', 'Attendance record created.');
                } else {
                    set_flash('error', 'Failed to create attendance record.');
                }
            } else {
                set_flash('error', 'Missing required data to update attendance.');
            }
        }
        
        $filter = isset($_POST['filter_date']) ? '?date='.$_POST['filter_date'] : '';
        // Preserve status filter if navigating back
        $statusParam = isset($_POST['status_filter']) && $_POST['status_filter'] ? '&status='.$_POST['status_filter'] : '';
        $this->redirect('/admin/attendance' . $filter . $statusParam);
    }

    public function attendanceLogs() {
        $empModel = new Employee();
        $employees = $empModel->getFullDetails();
        
        $selectedEmp = $_GET['emp_id'] ?? null;
        $logs = [];
        
        if ($selectedEmp) {
            $logModel = new AttendanceLog();
            $logs = $logModel->getLogsForEmployee($selectedEmp);
        }

        $this->view('admin/attendance_logs', [
            'title' => 'Attendance Logs',
            'employees' => $employees,
            'selectedEmp' => $selectedEmp,
            'logs' => $logs
        ]);
    }
    
    public function correctionRequests() {
        $reqModel = new AttendanceRequest();
        $requests = $reqModel->getAllPending();
        
        $this->view('admin/requests', [
            'title' => 'Correction Requests',
            'requests' => $requests
        ]);
    }

    public function actionRequest() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/requests');
        }
        verify_csrf_token($_POST['csrf_token'] ?? '');

        $requestId = $_POST['request_id'] ?? null;
        $action = $_POST['action'] ?? null; // 'approve' or 'reject'

        if($requestId && $action) {
            $db = Database::getInstance();
            $reqModel = new AttendanceRequest();
            $request = $reqModel->find($requestId);
            
            if(!$request || $request['status'] !== 'pending') {
                set_flash('error', 'Invalid or already processed request.');
                $this->redirect('/admin/requests');
            }

            try {
                $db->beginTransaction();

                if($action === 'approve') {
                    // Update the request status
                    $reqModel->updateStatus($requestId, 'approved');

                    // Calculate new hours
                    $hours = null;
                    if(!empty($request['requested_checkout'])) {
                        $in = strtotime($request['requested_checkin']);
                        $out = strtotime($request['requested_checkout']);
                        if($out > $in) {
                            $hours = round(($out - $in) / 3600, 2);
                        }
                    }

                    // Determine Status based on hours (Simplified for demo)
                    $newStatus = 'Present';
                    if($hours !== null && $hours < 4) $newStatus = 'Absent';
                    elseif($hours !== null && $hours < 8) $newStatus = 'Half Day';

                    if($request['attendance_id']) {
                        // Update existing attendance
                        $stmt = $db->prepare("UPDATE attendance SET check_in=?, check_out=?, working_hours=?, status=? WHERE id=?");
                        $stmt->execute([$request['requested_checkin'], $request['requested_checkout'], $hours, $newStatus, $request['attendance_id']]);
                        
                        // Log
                        $logModel = new AttendanceLog();
                        $logModel->logAction($request['employee_id'], $request['date'], 'Admin Approved Correction Request', $newStatus, $_SESSION['user_id']);
                    } else {
                        // Create new attendance record
                        $stmt = $db->prepare("INSERT INTO attendance (employee_id, date, check_in, check_out, working_hours, status) VALUES (?, ?, ?, ?, ?, ?)");
                        $stmt->execute([$request['employee_id'], $request['date'], $request['requested_checkin'], $request['requested_checkout'], $hours, $newStatus]);
                        
                        // Log
                        $logModel = new AttendanceLog();
                        $logModel->logAction($request['employee_id'], $request['date'], 'Admin Approved Correction Request (New Record manually created)', $newStatus, $_SESSION['user_id']);
                    }
                    set_flash('success', 'Request Approved. Attendance Updated.');
                } else if ($action === 'reject') {
                    $reqModel->updateStatus($requestId, 'rejected');
                    set_flash('success', 'Request Rejected.');
                }

                $db->commit();
            } catch(Exception $e) {
                $db->rollBack();
                set_flash('error', 'Error processing request: ' . $e->getMessage());
            }
        }
        $this->redirect('/admin/requests');
    }

    public function profileRequests() {
        $reqModel = new ProfileRequest();
        $requests = $reqModel->getAllPending();
        
        $this->view('admin/profile_requests', [
            'title' => 'Profile Update Requests',
            'requests' => $requests
        ]);
    }

    public function leaveRequests() {
        $reqModel = new LeaveRequest();
        $requests = $reqModel->getAll();

        $this->view('admin/leave_requests', [
            'title' => 'Leave Applications',
            'requests' => $requests
        ]);
    }

    public function actionLeaveRequest() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/leaves');
        }

        verify_csrf_token($_POST['csrf_token'] ?? '');

        $requestId = $_POST['request_id'] ?? '';
        $action = $_POST['action'] ?? '';

        if (empty($requestId) || !in_array($action, ['approve', 'reject'])) {
            set_flash('error', 'Invalid request.');
            $this->redirect('/admin/leaves');
        }

        $reqModel = new LeaveRequest();
        $request = $reqModel->find($requestId);

        if (!$request || $request['status'] !== 'pending') {
            set_flash('error', 'Request not found or already processed.');
            $this->redirect('/admin/leaves');
        }

        $adminRemark = trim($_POST['admin_remark'] ?? '');

        $db = Database::getInstance();

        if ($action === 'reject') {
            $reqModel->updateStatusAndRemark($requestId, 'rejected', $adminRemark);
            set_flash('success', 'Leave request rejected.');
        } else if ($action === 'approve') {
            try {
                $db->beginTransaction();

                // 1. Update Request status
                $reqModel->updateStatusAndRemark($requestId, 'approved', $adminRemark);

                // 2. Insert or update Attendance record for each date in range
                $statusToApply = ($request['leave_type'] === 'Half Day Leave') ? 'Half Day' : 'Absent';
                
                $begin = new DateTime($request['start_date']);
                $end = new DateTime($request['end_date']);
                $end->modify('+1 day'); // To include the end date in the period

                $interval = DateInterval::createFromDateString('1 day');
                $period = new DatePeriod($begin, $interval, $end);

                $logModel = new AttendanceLog();

                foreach ($period as $dt) {
                    $currentDate = $dt->format("Y-m-d");
                    
                    $stmt = $db->prepare("SELECT id FROM attendance WHERE employee_id = ? AND date = ?");
                    $stmt->execute([$request['employee_id'], $currentDate]);
                    $existingAtt = $stmt->fetch();

                    if ($existingAtt) {
                        $stmt = $db->prepare("UPDATE attendance SET status = ? WHERE id = ?");
                        $stmt->execute([$statusToApply, $existingAtt['id']]);
                    } else {
                        $stmt = $db->prepare("INSERT INTO attendance (employee_id, date, check_in, status) VALUES (?, ?, ?, ?)");
                        $stmt->execute([$request['employee_id'], $currentDate, '00:00:00', $statusToApply]);
                    }

                    // 3. Log into Audit Log
                    $logModel->logAction($request['employee_id'], $currentDate, 'Admin Approved ' . $request['leave_type'], $statusToApply, $_SESSION['user_id']);
                }

                $db->commit();
                $dateString = ($request['start_date'] === $request['end_date']) ? $request['start_date'] : "{$request['start_date']} to {$request['end_date']}";
                set_flash('success', "Leave request approved. Employee marked as $statusToApply for $dateString.");
            } catch (Exception $e) {
                $db->rollBack();
                set_flash('error', 'An error occurred while approving leave.');
            }
        }

        $this->redirect('/admin/leaves');
    }

    public function wfhRequests() {
        $reqModel = new WfhRequest();
        $requests = $reqModel->getAll();

        $this->view('admin/wfh_requests', [
            'title' => 'WFH Requests',
            'requests' => $requests
        ]);
    }

    public function actionWfhRequest() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/wfh-requests');
        }

        verify_csrf_token($_POST['csrf_token'] ?? '');

        $requestId = $_POST['request_id'] ?? '';
        $action = $_POST['action'] ?? '';

        if (empty($requestId) || !in_array($action, ['approve', 'reject'])) {
            set_flash('error', 'Invalid request.');
            $this->redirect('/admin/wfh-requests');
        }

        $reqModel = new WfhRequest();
        $request = $reqModel->find($requestId);

        if (!$request || $request['status'] !== 'pending') {
            set_flash('error', 'Request not found or already processed.');
            $this->redirect('/admin/wfh-requests');
        }

        $adminRemark = trim($_POST['admin_remark'] ?? '');

        if ($action === 'reject') {
            $reqModel->updateStatusAndRemark($requestId, 'rejected', $adminRemark);
            set_flash('success', 'WFH request rejected.');
        } else if ($action === 'approve') {
            $reqModel->updateStatusAndRemark($requestId, 'approved', $adminRemark);
            $dateString = ($request['start_date'] === $request['end_date']) ? $request['start_date'] : "{$request['start_date']} to {$request['end_date']}";
            set_flash('success', "WFH request approved for $dateString.");
        }

        $this->redirect('/admin/wfh-requests');
    }

    public function holidays() {
        $holidayModel = new Holiday();
        $holidays = $holidayModel->getAll();

        $this->view('admin/holidays', [
            'title' => 'Manage Holidays',
            'holidays' => $holidays
        ]);
    }

    public function addHoliday() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/holidays');
        }

        verify_csrf_token($_POST['csrf_token'] ?? '');

        $name = trim($_POST['name'] ?? '');
        $date = $_POST['holiday_date'] ?? '';

        if(empty($name) || empty($date)) {
            set_flash('error', 'All fields are required.');
        } else {
            $holidayModel = new Holiday();
            if($holidayModel->add($name, $date)) {
                set_flash('success', 'Holiday added successfully.');
            } else {
                set_flash('error', 'Failed to add holiday.');
            }
        }
        $this->redirect('/admin/holidays');
    }

    public function deleteHoliday() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/holidays');
        }

        verify_csrf_token($_POST['csrf_token'] ?? '');
        
        $id = $_POST['id'] ?? null;
        if($id) {
            $holidayModel = new Holiday();
            $holidayModel->deleteHoliday($id);
            set_flash('success', 'Holiday deleted successfully.');
        }
        $this->redirect('/admin/holidays');
    }

    public function announcements() {
        $annModel = new Announcement();
        $announcements = $annModel->getAll();

        $this->view('admin/announcements', [
            'title' => 'Notice Board',
            'announcements' => $announcements
        ]);
    }

    public function addAnnouncement() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/announcements');
        }

        verify_csrf_token($_POST['csrf_token'] ?? '');

        $title = trim($_POST['title'] ?? '');
        $message = trim($_POST['message'] ?? '');

        if(empty($title) || empty($message)) {
            set_flash('error', 'All fields are required.');
        } else {
            $annModel = new Announcement();
            if($annModel->add($title, $message)) {
                set_flash('success', 'Announcement posted successfully.');
            } else {
                set_flash('error', 'Failed to post announcement.');
            }
        }
        $this->redirect('/admin/announcements');
    }

    public function toggleAnnouncement() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/announcements');
        }

        verify_csrf_token($_POST['csrf_token'] ?? '');
        
        $id = $_POST['id'] ?? null;
        if($id) {
            $annModel = new Announcement();
            $annModel->toggleActive($id);
            set_flash('success', 'Announcement visibility toggled.');
        }
        $this->redirect('/admin/announcements');
    }

    public function deleteAnnouncement() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/announcements');
        }

        verify_csrf_token($_POST['csrf_token'] ?? '');
        
        $id = $_POST['id'] ?? null;
        if($id) {
            $annModel = new Announcement();
            $annModel->deleteAnnouncement($id);
            set_flash('success', 'Announcement deleted successfully.');
        }
        $this->redirect('/admin/announcements');
    }

    public function actionProfileRequest() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/profile-requests');
        }
        verify_csrf_token($_POST['csrf_token'] ?? '');

        $requestId = $_POST['request_id'] ?? null;
        $action = $_POST['action'] ?? null; // 'approve' or 'reject'

        if($requestId && $action) {
            $db = Database::getInstance();
            $reqModel = new ProfileRequest();
            
            // Re-fetch the request to ensure it is pending
            $stmt = $db->prepare("SELECT * FROM profile_update_requests WHERE id = ? AND status = 'pending'");
            $stmt->execute([$requestId]);
            $request = $stmt->fetch();
            
            if(!$request) {
                set_flash('error', 'Invalid or already processed request.');
                $this->redirect('/admin/profile-requests');
            }

            try {
                $db->beginTransaction();

                if($action === 'approve') {
                    $reqModel->updateStatus($requestId, 'approved');
                    $data = json_decode($request['requested_data'], true);
                    
                    if (isset($data['phone'])) {
                        $updateStmt = $db->prepare("UPDATE employees SET phone = ? WHERE id = ?");
                        $updateStmt->execute([$data['phone'], $request['employee_id']]);
                    }
                    
                    set_flash('success', 'Profile Update Approved.');
                } else if ($action === 'reject') {
                    $reqModel->updateStatus($requestId, 'rejected');
                    set_flash('success', 'Profile Update Rejected.');
                }

                $db->commit();
            } catch(Exception $e) {
                $db->rollBack();
                set_flash('error', 'Error processing request: ' . $e->getMessage());
            }
        }
        $this->redirect('/admin/profile-requests');
    }
    
    public function reports() { 
        $attendanceModel = new Attendance();
        $holidayModel = new Holiday();
        $employeeModel = new Employee();
        
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? date('Y-m-d');
        
        // 1. Calculate Expected Working Days
        $begin = new DateTime($startDate);
        $end = new DateTime($endDate);
        $end->modify('+1 day');
        $interval = new DateInterval('P1D');
        $period = new DatePeriod($begin, $interval, $end);
        
        $totalDays = 0;
        $weekends = 0;
        foreach ($period as $dt) {
            $totalDays++;
            if ($dt->format('N') >= 6) { // 6 = Sat, 7 = Sun
                $weekends++;
            }
        }
        $holidaysCount = $holidayModel->getHolidaysCountInRange($startDate, $endDate);
        $expectedWorkingDays = $totalDays - $weekends - $holidaysCount;
        if($expectedWorkingDays < 0) $expectedWorkingDays = 0;

        // 2. Fetch raw records and aggregate
        $records = $attendanceModel->getByDateRange($startDate, $endDate);
        
        $employees = $employeeModel->getFullDetails();
        $summary = [];
        foreach($employees as $emp) {
            $summary[$emp['id']] = [
                'name' => $emp['first_name'] . ' ' . $emp['last_name'],
                'department' => $emp['department_name'] ?? 'N/A',
                'present' => 0,
                'absent' => 0,
                'half_day' => 0,
                'total_hours' => 0
            ];
        }

        foreach($records as $rec) {
            $eid = $rec['employee_id'];
            if(!isset($summary[$eid])) continue;
            
            if($rec['status'] == 'Present') $summary[$eid]['present']++;
            if($rec['status'] == 'Absent') $summary[$eid]['absent']++;
            if($rec['status'] == 'Half Day') $summary[$eid]['half_day']++;
            
            if($rec['working_hours']) {
                $summary[$eid]['total_hours'] += (float)$rec['working_hours'];
            }
        }

        $this->view('admin/reports', [
            'title' => 'Attendance Reports',
            'records' => $records,
            'summary' => $summary,
            'expectedWorkingDays' => $expectedWorkingDays,
            'holidaysCount' => $holidaysCount,
            'startDate' => $startDate,
            'endDate' => $endDate
        ]);
    }

    public function generateReport() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/reports');
        }
        verify_csrf_token($_POST['csrf_token'] ?? '');

        $startDate = $_POST['start_date'] ?? date('Y-m-01');
        $endDate = $_POST['end_date'] ?? date('Y-m-d');
        $format = $_POST['format'] ?? 'csv';

        $attendanceModel = new Attendance();
        $records = $attendanceModel->getByDateRange($startDate, $endDate);

        if($format === 'csv') {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="attendance_report_'.$startDate.'_to_'.$endDate.'.csv"');
            $output = fopen('php://output', 'w');
            
            // CSV Header
            fputcsv($output, ['Date', 'Employee Name', 'Department', 'Check-In', 'Check-Out', 'Hours', 'Status']);
            
            // CSV Data
            foreach($records as $rec) {
                fputcsv($output, [
                    "\t" . $rec['date'],
                    $rec['first_name'] . ' ' . $rec['last_name'],
                    $rec['department_name'] ?? 'N/A',
                    $rec['check_in'],
                    $rec['check_out'] ?? 'N/A',
                    $rec['working_hours'] ?? 'N/A',
                    $rec['status']
                ]);
            }
            fclose($output);
            exit();
        }

        $this->redirect('/admin/reports');
    }

    public function exportAttendance() {
        $filterDate = $_GET['date'] ?? date('Y-m-d');

        $db = Database::getInstance();
        $stmt = $db->prepare(
            "SELECT a.*, e.first_name, e.last_name, d.name as department_name
             FROM attendance a
             JOIN employees e ON a.employee_id = e.id
             LEFT JOIN departments d ON e.department_id = d.id
             WHERE a.date = ?
             ORDER BY e.first_name ASC"
        );
        $stmt->execute([$filterDate]);
        $records = $stmt->fetchAll();

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="attendance_' . $filterDate . '.csv"');
        $output = fopen('php://output', 'w');

        fputcsv($output, ['Date', 'Employee Name', 'Department', 'Check-In', 'Check-Out', 'Hours', 'Status', 'Work Mode']);

        foreach($records as $rec) {
            fputcsv($output, [
                $rec['date'],
                $rec['first_name'] . ' ' . $rec['last_name'],
                $rec['department_name'] ?? 'N/A',
                $rec['check_in'],
                $rec['check_out'] ?? 'N/A',
                $rec['working_hours'] ?? 'N/A',
                $rec['status'],
                $rec['work_mode'] ?? 'Office'
            ]);
        }
        fclose($output);
        exit();
    }

    public function settings() {
        $settingModel = new Setting();
        $settings = $settingModel->getAllMapped();
        $this->view('admin/settings', [
            'title' => 'System Settings',
            'settings' => $settings
        ]);
    }

    public function updateSettings() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/settings');
        }
        verify_csrf_token($_POST['csrf_token'] ?? '');

        $settingModel = new Setting();
        
        // Loop through POST data and update settings if they exist
        foreach($_POST['settings'] as $key => $value) {
            $settingModel->update($key, trim($value));
        }

        set_flash('success', 'System settings updated successfully.');
        $this->redirect('/admin/settings');
    }
}
