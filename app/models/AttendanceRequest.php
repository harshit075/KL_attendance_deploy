<?php

class AttendanceRequest extends Model {
    protected $table = 'attendance_requests';

    public function getAllPending() {
        $stmt = $this->db->prepare("SELECT r.*, e.first_name, e.last_name, u.email, a.check_in as old_checkin, a.check_out as old_checkout, a.date as orig_date
                                    FROM attendance_requests r 
                                    JOIN employees e ON r.employee_id = e.id 
                                    JOIN users u ON e.user_id = u.id
                                    LEFT JOIN attendance a ON r.attendance_id = a.id 
                                    WHERE r.status = 'pending' 
                                    ORDER BY r.created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getEmployeeRequests($employeeId) {
        $stmt = $this->db->prepare("SELECT r.*, a.check_in as old_checkin, a.check_out as old_checkout 
                                    FROM attendance_requests r 
                                    LEFT JOIN attendance a ON r.attendance_id = a.id 
                                    WHERE r.employee_id = :emp_id 
                                    ORDER BY r.created_at DESC");
        $stmt->execute(['emp_id' => $employeeId]);
        return $stmt->fetchAll();
    }
    
    public function updateStatus($requestId, $status) {
        $stmt = $this->db->prepare("UPDATE attendance_requests SET status = :status WHERE id = :id");
        return $stmt->execute(['status' => $status, 'id' => $requestId]);
    }
}
