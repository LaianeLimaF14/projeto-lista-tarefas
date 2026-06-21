<?php
require_once 'models/UserDAO.php';

class AuthController {
    private $userDAO;

    public function __construct() {
        $this->userDAO = new UserDAO();
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['auth_action']) && $_POST['auth_action'] === 'login') {
            $email = $_POST['email'];
            $password = $_POST['password'];

            $user = $this->userDAO->getByEmail($email);

            // Verifica se o utilizador existe e valida a password com hash
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                header('Location: ?action=dashboard');
                exit;
            } else {
                $error = "E-mail ou senha incorretos.";
                require 'views/login.php';
            }
        } else {
            require 'views/login.php';
        }
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['auth_action']) && $_POST['auth_action'] === 'register') {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = $_POST['password'];

            if ($this->userDAO->getByEmail($email)) {
                $error = "Este e-mail já se encontra registado.";
                require 'views/login.php';
            } else {
                $this->userDAO->create($name, $email, $password);
                $success = "Conta criada com sucesso!";
                require 'views/login.php';
            }
        } else {
            require 'views/login.php';
        }
    }

    public function logout() {
        session_destroy();
        header('Location: ?action=login');
        exit;
    }
}
?>