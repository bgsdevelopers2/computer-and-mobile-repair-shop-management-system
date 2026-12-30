<?php

if (session_status() === PHP_SESSION_NONE) {
    init_secure_session();
}

$scriptName = basename((string) ($_SERVER['SCRIPT_NAME'] ?? ''));
$requestUri = (string) ($_SERVER['REQUEST_URI'] ?? '');
$isLoginPage = ($scriptName === 'login.php' || strpos($requestUri, 'admin/login.php') !== false);

if (!is_authenticated_staff() && !$isLoginPage) {
    redirect('admin/login.php');
}

if (is_authenticated_staff() && $isLoginPage) {
    redirect('admin/index.php');
}
