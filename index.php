<?php
session_start();

require_once 'controllers/AuthController.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'login';

// Proteção de rotas: Ações públicas que não exigem login
$publicActions = ['login', 'register'];

if (!isset($_SESSION['user_id']) && !in_array($action, $publicActions)) {
    header('Location: ?action=login');
    exit;
}

switch ($action) {
    case 'login':
        $authController = new AuthController();
        $authController->login();
        break;
    case 'register':
        $authController = new AuthController();
        $authController->register();
        break;
    case 'logout':
        $authController = new AuthController();
        $authController->logout();
        break;
        
    // ROTAS DE TAREFAS (REQUISITO 2)
    case 'dashboard':
        require_once 'controllers/TaskController.php';
        $controller = new TaskController();
        $controller->index();
        break;
    case 'task_create':
        require_once 'controllers/TaskController.php';
        $controller = new TaskController();
        $controller->create();
        break;
    case 'task_edit':
        require_once 'controllers/TaskController.php';
        $controller = new TaskController();
        $controller->edit();
        break;
    case 'task_delete':
        require_once 'controllers/TaskController.php';
        $controller = new TaskController();
        $controller->delete();
        break;

    // ROTAS DA TELA CRIADA POR MIM (REQUISITO 3 - PRODUTOS)
    case 'products':
        require_once 'controllers/ProductController.php';
        $controller = new ProductController();
        $controller->index();
        break;
    case 'product_create':
        require_once 'controllers/ProductController.php';
        $controller = new ProductController();
        $controller->create();
        break;
    case 'product_edit':
        require_once 'controllers/ProductController.php';
        $controller = new ProductController();
        $controller->edit();
        break;
    case 'product_delete':
        require_once 'controllers/ProductController.php';
        $controller = new ProductController();
        $controller->delete();
        break;
        
    default:
        http_response_code(404);
        echo "Página não encontrada!";
        break;
}
?>