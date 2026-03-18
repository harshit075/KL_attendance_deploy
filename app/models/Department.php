<?php

class Department extends Model {
    protected $table = 'departments';

    public function create($name, $description) {
        $stmt = $this->db->prepare("INSERT INTO departments (name, description) VALUES (:name, :description)");
        try {
            return $stmt->execute([
                'name' => $name,
                'description' => $description
            ]);
        } catch (PDOException $e) {
            // Handle duplicate entry exception
            if ($e->getCode() == 23000) {
                return false;
            }
            throw $e;
        }
    }
}
