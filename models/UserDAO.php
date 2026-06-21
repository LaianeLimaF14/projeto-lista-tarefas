<?php
require_once 'config/Database.php';

class UserDAO {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function create($name, $email, $password) {
        // Hashing seguro com Bcrypt
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        
        $stmt = $this->db->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        return $stmt->execute([$name, $email, $hashedPassword]);
    }

    public function getByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>