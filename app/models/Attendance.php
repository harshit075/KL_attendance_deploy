<?php

class Attendance extends Model {
    protected $table = 'attendance';

    public function getTodayAttendance() {
        $today = date('Y-m-d');
        $stmt = $this->db->prepare("SELECT a.*, e.first_name, e.last_name, d.name as department_name 
                                    FROM attendance a 
                                    JOIN employees e ON a.employee_id = e.id 
                                    LEFT JOIN departments d ON e.department_id = d.id 
                                    WHERE a.date = :today 
                                    ORDER BY a.check_in DESC");
        $stmt->execute(['today' => $today]);
        return $stmt->fetchAll();
    }

    public function getByDateRange($startDate, $endDate) {
        $stmt = $this->db->prepare("SELECT a.*, e.first_name, e.last_name, d.name as department_name 
                                    FROM attendance a 
                                    JOIN employees e ON a.employee_id = e.id 
                                    LEFT JOIN departments d ON e.department_id = d.id 
                                    WHERE a.date >= :start_date AND a.date <= :end_date 
                                    ORDER BY a.date DESC, e.first_name ASC");
        $stmt->execute(['start_date' => $startDate, 'end_date' => $endDate]);
        return $stmt->fetchAll();
    }

    public function getEmployeeAttendance($employeeId, $limit = 30) {
        $stmt = $this->db->prepare("SELECT * FROM attendance 
                                    WHERE employee_id = :emp_id 
                                    ORDER BY date DESC LIMIT :limit");
        // Bind Param with PDO::PARAM_INT for limit
        $stmt->bindValue(':emp_id', $employeeId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function checkTodayStatus($employeeId) {
        $today = date('Y-m-d');
        $stmt = $this->db->prepare("SELECT * FROM attendance WHERE employee_id = :emp_id AND date = :today LIMIT 1");
        $stmt->execute(['emp_id' => $employeeId, 'today' => $today]);
        return $stmt->fetch();
    }
}
