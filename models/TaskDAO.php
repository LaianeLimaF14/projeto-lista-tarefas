<?php
require_once 'config/Database.php';

class TaskDAO {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAllByUser($user_id) {
        $stmt = $this->db->prepare("SELECT * FROM tasks WHERE user_id = ? ORDER BY id DESC");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByIdAndUser($id, $user_id) {
        $stmt = $this->db->prepare("SELECT * FROM tasks WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $user_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($user_id, $title, $status) {
        $stmt = $this->db->prepare("INSERT INTO tasks (user_id, title, status) VALUES (?, ?, ?)");
        return $stmt->execute([$user_id, $title, $status]);
    }

    public function update($id, $user_id, $title, $status) {
        $stmt = $this->db->prepare("UPDATE tasks SET title=?, status=? WHERE id=? AND user_id=?");
        return $stmt->execute([$title, $status, $id, $user_id]);
    }

    public function delete($id, $user_id) {
        $stmt = $this->db->prepare("DELETE FROM tasks WHERE id=? AND user_id=?");
        return $stmt->execute([$id, $user_id]);
    }
}
?>