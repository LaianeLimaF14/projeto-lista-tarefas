<?php
require_once 'config/Database.php';

class ProductDAO {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAllByUser($user_id) {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE user_id = ? ORDER BY id DESC");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($user_id, $name, $description, $price) {
        $stmt = $this->db->prepare("INSERT INTO products (user_id, name, description, price) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$user_id, $name, $description, $price]);
    }

    // Adicione o filtro de user_id no edit/delete para segurança
    public function update($id, $user_id, $name, $description, $price) {
        $stmt = $this->db->prepare("UPDATE products SET name=?, description=?, price=? WHERE id=? AND user_id=?");
        return $stmt->execute([$name, $description, $price, $id, $user_id]);
    }

    public function delete($id, $user_id) {
        $stmt = $this->db->prepare("DELETE FROM products WHERE id=? AND user_id=?");
        return $stmt->execute([$id, $user_id]);
    }

    public function getByIdAndUser($id, $user_id) {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $user_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}