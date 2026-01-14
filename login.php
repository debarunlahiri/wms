<?php
require_once __DIR__ . '/includes/bootstrap.php';

// Redirect if already logged in
if ($auth->isLoggedIn()) {
    Utils::redirect(BASE_PATH . '/dashboard.php');
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = Utils::sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password';
    } else {
        if ($auth->login($username, $password)) {
            Utils::redirect(BASE_PATH . '/dashboard.php');
        } else {
            $error = 'Invalid username or password';
        }
    }
}

include VIEWS_PATH . '/login.view.php';
