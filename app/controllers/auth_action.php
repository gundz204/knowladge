<?php
require_once 'AuthController.php';

$controller = new AuthController();
$action = $_GET['action'] ?? '';

switch($action) {
    case 'login':
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->login($_POST);
        }
        break;

    case 'register':
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->register($_POST);
        }
        break;

    case 'logout':
        $controller->logout();
        break;

    default:
        header("Location: ../../views/auth/login.php");
        exit;
}
?>
