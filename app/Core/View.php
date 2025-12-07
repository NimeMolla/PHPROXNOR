<?php
namespace App\Core;

class View
{
    public static function render($path, $data = [])
    {
        extract($data);
        require __DIR__ . '/../../views/layout/header.php';
        require __DIR__ . '/../../views/' . $path . '.php';
        require __DIR__ . '/../../views/layout/footer.php';
    }
}