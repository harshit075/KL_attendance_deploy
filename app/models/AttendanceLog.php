<?php

class AttendanceLog extends Model {

    protected $table = 'attendance_logs';

    public function logAction($employeeId, $attendanceDate, $action, $status, $performedByUserId) {
        $db = Database::getInstance();
        $stmt = $db->prepare("INSERT INTO {$this->table} (employee_id, attendance_date, action, status, performed_by) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$employeeId, $attendanceDate, $action, $status, $performedByUserId]);
    }

    public function getLogsForEmployee($employeeId) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT a.*, u.role as performed_by_role, e.first_name as performed_by_fname, e.last_name as performed_by_lname 
                              FROM {$this->table} a
                              JOIN users u ON a.performed_by = u.id
                              LEFT JOIN employees e ON u.id = e.user_id
                              WHERE a.employee_id = ?
                              ORDER BY a.created_at DESC");
        $stmt->execute([$employeeId]);
        return $stmt->fetchAll();
    }
}
