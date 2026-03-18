<?php

class Holiday extends Model {
    protected $table = 'holidays';

    public function getAll() {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} ORDER BY holiday_date ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function add($name, $date) {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (name, holiday_date) VALUES (:name, :date)");
        return $stmt->execute([
            'name' => $name,
            'date' => $date
        ]);
    }

    public function deleteHoliday($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    // Get count of holidays within a specific date range
    public function getHolidaysCountInRange($startDate, $endDate) {
        $stmt = $this->db->prepare("SELECT COUNT(id) FROM {$this->table} WHERE holiday_date >= :start_date AND holiday_date <= :end_date");
        $stmt->execute([
            'start_date' => $startDate,
            'end_date' => $endDate
        ]);
        return (int)$stmt->fetchColumn();
    }
}
