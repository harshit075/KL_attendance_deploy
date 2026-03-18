<?php

class ProfileRequest extends Model {
    protected $table = 'profile_update_requests';

    public function create($employeeId, $requestedData) {
        $stmt = $this->db->prepare("INSERT INTO profile_update_requests (employee_id, requested_data, status) VALUES (?, ?, 'pending')");
        return $stmt->execute([$employeeId, json_encode($requestedData)]);
    }

    public function getAllPending() {
        $stmt = $this->db->query("SELECT p.*, e.first_name, e.last_name, u.email 
                                  FROM profile_update_requests p 
                                  JOIN employees e ON p.employee_id = e.id 
                                  JOIN users u ON e.user_id = u.id
                                  WHERE p.status = 'pending' 
                                  ORDER BY p.created_at DESC");
        return $stmt->fetchAll();
    }

    public function updateStatus($id, $status) {
        $stmt = $this->db->prepare("UPDATE profile_update_requests SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }
}
