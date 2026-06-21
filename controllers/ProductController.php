<?php
require_once 'models/ProductDAO.php';

class ProductController {
    private $productDAO;

    public function __construct() {
        $this->productDAO = new ProductDAO();
    }

    public function index() {
        $products = $this->productDAO->getAllByUser($_SESSION['user_id']);
        require 'views/products/index.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->productDAO->create($_SESSION['user_id'], $_POST['name'], $_POST['description'], $_POST['price']);
            header('Location: ?action=products');
        } else {
            require 'views/products/form.php';
        }
    }

    public function edit() {
        $id = $_GET['id'];
        $user_id = $_SESSION['user_id'];
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->productDAO->update($id, $user_id, $_POST['name'], $_POST['description'], $_POST['price']);
            header('Location: ?action=products');
        } else {
            // Busca o produto no banco
            $product = $this->productDAO->getByIdAndUser($id, $user_id);
            // Passa a variável $product para a view
            require 'views/products/form.php';
        }
    }

    public function delete() {
        $this->productDAO->delete($_GET['id'], $_SESSION['user_id']);
        header('Location: ?action=products');
    }
}