<?php

class Employee extends Model {
    protected $table = 'employees';

    public function findByUserId($userId) {
        $stmt = $this->db->prepare("SELECT e.*, d.name as department_name, u.email 
                                    FROM employees e 
                                    LEFT JOIN departments d ON e.department_id = d.id 
                                    JOIN users u ON e.user_id = u.id 
                                    WHERE e.user_id = :user_id LIMIT 1");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetch();
    }
    
    public function getFullDetails() {
        $stmt = $this->db->prepare("SELECT e.*, d.name as department_name, u.email, u.status 
                                    FROM employees e 
                                    LEFT JOIN departments d ON e.department_id = d.id 
                                    JOIN users u ON e.user_id = u.id");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
