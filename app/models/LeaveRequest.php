<?php

class LeaveRequest extends Model {

    protected $table = 'leave_requests';

    public function create($employeeId, $startDate, $endDate, $leaveType, $reason) {
        $db = Database::getInstance();
        $stmt = $db->prepare("INSERT INTO {$this->table} (employee_id, start_date, end_date, leave_type, reason) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$employeeId, $startDate, $endDate, $leaveType, $reason]);
    }

    public function getAll() {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT lr.*, e.first_name, e.last_name, u.email 
                            FROM {$this->table} lr 
                            JOIN employees e ON lr.employee_id = e.id 
                            JOIN users u ON e.user_id = u.id 
                            ORDER BY lr.created_at DESC");
        return $stmt->fetchAll();
    }

    public function getEmployeeRequests($employeeId) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM {$this->table} WHERE employee_id = ? ORDER BY created_at DESC");
        $stmt->execute([$employeeId]);
        return $stmt->fetchAll();
    }

    public function updateStatusAndRemark($id, $status, $remark = null) {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE {$this->table} SET status = ?, admin_remark = ? WHERE id = ?");
        return $stmt->execute([$status, $remark, $id]);
    }

    public function find($id) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
