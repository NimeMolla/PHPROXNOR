<?php
return [
    // 'db' => [
    //     'host' => getenv('DB_HOST') ?: 'db',
    //     'name' => getenv('DB_NAME') ?: 'phproxnor',
    //     'user' => getenv('DB_USER') ?: 'app',
    //     'pass' => getenv('DB_PASS') ?: 'secret',
    //     'charset' => 'utf8mb4'
    // ],
    'db' => [
    'host' => '127.0.0.1',
    'name' => 'phproxnor',
    'user' => 'root',
    'pass' => '',        // default XAMPP root password is empty
    'charset' => 'utf8mb4'
  ],
    'salt' => 'ChangeThisToASecureRandomSalt_ReplaceInProduction',
    'cookie_name' => 'roxnor_submitted',
];