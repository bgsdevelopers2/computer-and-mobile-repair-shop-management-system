<?php

require_once __DIR__ . '/../config.php';

class Login extends DBConnection
{
    private SystemSettings $settings;

    public function __construct()
    {
        global $_settings;
        $this->settings = $_settings;
        parent::__construct();
    }

    public function index(): void
    {
        http_response_code(403);
        echo '<h1>Access Denied</h1> <a href="' . e(base_url) . '">Go Back.</a>';
    }

    public function login(): string
    {
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            return json_encode(['status' => 'incorrect']);
        }

        $res = $this->fetchOne('SELECT * FROM users WHERE username = ? LIMIT 1', [$username]);
        if (!$res || !password_verify($password, (string) ($res['password'] ?? ''))) {
            return json_encode(['status' => 'incorrect']);
        }

        if ((int) ($res['status'] ?? 0) !== 1) {
            return json_encode(['status' => 'notverified']);
        }

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }

        unset($_SESSION['userdata']);
        foreach ($res as $k => $v) {
            if (!is_numeric($k) && $k !== 'password') {
                $this->settings->set_userdata($k, $v);
            }
        }
        $this->settings->set_userdata('login_type', 1);

        $this->execute("UPDATE users SET last_login = datetime('now') WHERE id = ?", [(int) $res['id']]);

        return json_encode(['status' => 'success']);
    }

    public function logout(): void
    {
        $this->settings->sess_des();
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
        redirect('admin/login.php');
    }
}

$action = !isset($_GET['f']) ? 'none' : strtolower((string) $_GET['f']);
$auth = new Login();
switch ($action) {
    case 'login':
        header('Content-Type: application/json; charset=utf-8');
        echo $auth->login();
        break;
    case 'logout':
        $auth->logout();
        break;
    default:
        $auth->index();
        break;
}
