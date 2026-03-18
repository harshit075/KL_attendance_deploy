<?php

class WfhRequest extends Model {
    protected $table = 'wfh_requests';

    public function create($employeeId, $startDate, $endDate, $reason) {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (employee_id, start_date, end_date, reason) 
                                    VALUES (:employee_id, :start_date, :end_date, :reason)");
        return $stmt->execute([
            'employee_id' => $employeeId,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'reason' => $reason
        ]);
    }

    public function getEmployeeRequests($employeeId) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE employee_id = :employee_id ORDER BY created_at DESC");
        $stmt->execute(['employee_id' => $employeeId]);
        return $stmt->fetchAll();
    }

    public function getAll() {
        $stmt = $this->db->prepare("SELECT w.*, e.first_name, e.last_name, e.designation 
                                    FROM {$this->table} w 
                                    JOIN employees e ON w.employee_id = e.id 
                                    ORDER BY w.created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function updateStatusAndRemark($id, $status, $adminRemark) {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET status = :status, admin_remark = :admin_remark WHERE id = :id");
        return $stmt->execute([
            'status' => $status,
            'admin_remark' => $adminRemark,
            'id' => $id
        ]);
    }
    
    /**
     * Checks if a specific date is covered by an approved WFH request for this employee
     */
    public function isApprovedForDate($employeeId, $date) {
        $stmt = $this->db->prepare("SELECT id FROM {$this->table} 
                                    WHERE employee_id = :emp_id 
                                    AND status = 'approved' 
                                    AND :date_val BETWEEN start_date AND end_date
                                    LIMIT 1");
        $stmt->execute([
            'emp_id' => $employeeId,
            'date_val' => $date
        ]);
        return $stmt->fetchColumn() !== false;
    }
}
