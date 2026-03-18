<?php

class Announcement extends Model {
    protected $table = 'announcements';

    public function getAll() {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} ORDER BY created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getActive() {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function add($title, $message) {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (title, message) VALUES (:title, :message)");
        return $stmt->execute([
            'title' => $title,
            'message' => $message
        ]);
    }

    public function toggleActive($id) {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET is_active = NOT is_active WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function deleteAnnouncement($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
