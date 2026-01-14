<?php
require_once __DIR__ . '/includes/bootstrap.php';

// Logout handler
$auth->logout();
Utils::redirect(BASE_PATH . '/login.php');
