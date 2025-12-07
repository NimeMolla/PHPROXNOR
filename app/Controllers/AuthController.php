<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\User;

class AuthController extends Controller
{
    private $db;
    private $config;

    public function __construct()
    {
        $this->config = require __DIR__ . '/../Config/config.php';
        $this->db = Database::getInstance($this->config['db'])->pdo();
    }

    public function showSignup()
    {
        $this->view('auth/signup');
    }

    public function signup()
    {
        // Backend validation
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!$name || !$email || !$password) {
            echo json_encode(['status' => 'error', 'message' => 'All fields required']);
            return;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid email']);
            return;
        }

        $userModel = new User($this->db);
        if ($userModel->findByEmail($email)) {
            echo json_encode(['status' => 'error', 'message' => 'Email already exists']);
            return;
        }

        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $userModel->create($name, $email, $hashed);
        echo json_encode(['status' => 'success', 'message' => 'Account created. Please login.']);
    }

    public function showLogin()
    {
        $this->view('auth/login');
    }

    public function login()
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!$email || !$password) {
            echo json_encode(['status' => 'error', 'message' => 'All fields required']);
            return;
        }

        $userModel = new User($this->db);
        $user = $userModel->findByEmail($email);
        if (!$user || !password_verify($password, $user['password'])) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid credentials']);
            return;
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        echo json_encode(['status' => 'success', 'message' => 'Logged in']);
    }

    public function logout()
    {
        session_unset();
        session_destroy();
        $this->redirect('/login');
    }
}