<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\Submission;

class SubmissionController extends Controller
{
    private $db;
    private $config;

    public function __construct()
    {
        $this->config = require __DIR__ . '/../Config/config.php';
        $this->db = Database::getInstance($this->config['db'])->pdo();
    }

    public function index()
    {
        $this->redirect('/submission/create');
    }

    public function create()
    {
        if (!$this->isAuthenticated()) {
            $this->redirect('/login');
        }
        $this->view('submission/create', ['user' => $_SESSION]);
    }

    public function store()
    {
        header('Content-Type: application/json; charset=utf-8');
        if (!$this->isAuthenticated()) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }
        // Backend validation
        $data = [
            'amount' => $_POST['amount'] ?? '',
            'buyer' => trim($_POST['buyer'] ?? ''),
            'receipt_id' => trim($_POST['receipt_id'] ?? ''),
            'items' => trim($_POST['items'] ?? ''),
            'buyer_email' => trim($_POST['buyer_email'] ?? ''),
            'note' => trim($_POST['note'] ?? ''),
            'city' => trim($_POST['city'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'entry_by' => trim($_POST['entry_by'] ?? '')
        ];

        // validations
        if (!ctype_digit($data['amount'])) { echo json_encode(['status'=>'error','message'=>'Amount must be numeric']); return; }
        if (!preg_match('/^[A-Za-z0-9 ]{1,20}$/u', $data['buyer'])) { echo json_encode(['status'=>'error','message'=>'Buyer invalid']); return; }
        if ($data['receipt_id'] === '') { echo json_encode(['status'=>'error','message'=>'Receipt id required']); return; }
        if ($data['items'] === '') { echo json_encode(['status'=>'error','message'=>'Items required']); return; }
        if (!filter_var($data['buyer_email'], FILTER_VALIDATE_EMAIL)) { echo json_encode(['status'=>'error','message'=>'Invalid email']); return; }
        // note not more than 30 words
        if ($data['note']) {
            $words = preg_split('/\s+/u', trim($data['note']));
            if (count($words) > 30) { echo json_encode(['status'=>'error','message'=>'Note exceeds 30 words']); return; }
        }
        if ($data['city'] && !preg_match('/^[\p{L} ]+$/u', $data['city'])) { echo json_encode(['status'=>'error','message'=>'City invalid']); return; }
        if (!ctype_digit(str_replace('-', '', $data['phone']))) { echo json_encode(['status'=>'error','message'=>'Phone invalid']); return; }
        if (!ctype_digit($data['entry_by'])) { echo json_encode(['status'=>'error','message'=>'Entry_by should be numeric']); return; }

        // cookie check - also check server cookie
        $cookieName = $this->config['cookie_name'];
        if (!empty($_COOKIE[$cookieName])) {
            echo json_encode(['status'=>'error','message'=>'You have already submitted in the last 24 hours']);
            return;
        }

        $buyer_ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $hash_key = hash('sha512', $data['receipt_id'] . $this->config['salt']);
        $entry_at = date('Y-m-d');

        $submissionModel = new Submission($this->db);
        $id = $submissionModel->create([
            'amount' => $data['amount'],
            'buyer' => $data['buyer'],
            'receipt_id' => $data['receipt_id'],
            'items' => $data['items'],
            'buyer_email' => $data['buyer_email'],
            'buyer_ip' => $buyer_ip,
            'note' => $data['note'],
            'city' => $data['city'],
            'phone' => $data['phone'],
            'hash_key' => $hash_key,
            'entry_at' => $entry_at,
            'entry_by' => $data['entry_by'],
            'entry_user_id' => $_SESSION['user_id']
        ]);

        // set cookie 24h
        setcookie($cookieName, '1', time() + 86400, '/');

        echo json_encode(['status' => 'success', 'message' => 'Submission stored', 'id' => $id]);
    }

    public function list()
    {
        if (!$this->isAuthenticated()) {
            $this->redirect('/login');
        }
        $from = $_GET['from'] ?? null;
        $to = $_GET['to'] ?? null;
        $user_id = $_GET['user_id'] ?? null;

        $submissionModel = new Submission($this->db);
        $results = $submissionModel->getAllFiltered($from, $to, $user_id);

        $this->view('submission/list', ['submissions' => $results]);
    }
}