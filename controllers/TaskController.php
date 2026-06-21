<?php
require_once 'models/TaskDAO.php';

class TaskController {
    private $taskDAO;

    public function __construct() {
        $this->taskDAO = new TaskDAO();
    }

    // Carrega o Dashboard com as tarefas do usuário
    public function index() {
        $user_id = $_SESSION['user_id'];
        $tasks = $this->taskDAO->getAllByUser($user_id);
        require 'views/dashboard.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->taskDAO->create($_SESSION['user_id'], $_POST['title'], $_POST['status']);
            header('Location: ?action=dashboard');
        } else {
            require 'views/tasks/form.php';
        }
    }

    public function edit() {
        $id = $_GET['id'];
        $user_id = $_SESSION['user_id'];
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->taskDAO->update($id, $user_id, $_POST['title'], $_POST['status']);
            header('Location: ?action=dashboard');
        } else {
            $task = $this->taskDAO->getByIdAndUser($id, $user_id);
            require 'views/tasks/form.php';
        }
    }

    public function delete() {
        $this->taskDAO->delete($_GET['id'], $_SESSION['user_id']);
        header('Location: ?action=dashboard');
    }
}
?>