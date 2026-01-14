<?php
// Bootstrap file - loads all necessary files
require_once __DIR__ . '/../config/config.php';
require_once INCLUDES_PATH . '/Database.php';
require_once INCLUDES_PATH . '/Auth.php';
require_once INCLUDES_PATH . '/Utils.php';

// Initialize authentication
$auth = new Auth();
