<?php
namespace App\Core;

class Controller
{
    protected function view($path, $data = [])
    {
        extract($data);
        require_once __DIR__ . '/../../views/layout/header.php';
        require_once __DIR__ . '/../../views/' . $path . '.php';
        require_once __DIR__ . '/../../views/layout/footer.php';
    }

    protected function redirect($path)
    {
        header('Location: ' . $path);
        exit;
    }

    protected function isAuthenticated()
    {
        return !empty($_SESSION['user_id']);
    }
}