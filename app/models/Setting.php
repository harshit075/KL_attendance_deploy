<?php

class Setting extends Model {
    protected $table = 'settings';

    // Get all settings as a Key-Value array
    public function getAllMapped() {
        $stmt = $this->db->query("SELECT setting_key, setting_value FROM settings");
        $results = $stmt->fetchAll();
        $mapped = [];
        foreach($results as $row) {
            $mapped[$row['setting_key']] = $row['setting_value'];
        }
        return $mapped;
    }

    public function update($key, $value) {
        $stmt = $this->db->prepare("UPDATE settings SET setting_value = :value WHERE setting_key = :key");
        return $stmt->execute(['value' => $value, 'key' => $key]);
    }
}
