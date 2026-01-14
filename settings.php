<?php
require_once __DIR__ . '/includes/bootstrap.php';
$auth->requireLogin();

$db = Database::getInstance();
$currentUser = $auth->getCurrentUser();

// Handle settings updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_profile') {
        $full_name = Utils::sanitize($_POST['full_name']);
        $email = Utils::sanitize($_POST['email']);
        $phone = Utils::sanitize($_POST['phone']);

        try {
            $db->execute(
                "UPDATE users SET full_name = ?, email = ?, phone = ? WHERE id = ?",
                [$full_name, $email, $phone, $currentUser['id']]
            );

            $_SESSION['full_name'] = $full_name;
            $auth->logActivity($currentUser['id'], 'update_profile', 'user', $currentUser['id']);
            $_SESSION['success'] = 'Profile updated successfully!';
        } catch (Exception $e) {
            $_SESSION['error'] = 'Failed to update profile: ' . $e->getMessage();
        }

        header('Location: ' . BASE_PATH . '/settings.php');
        exit;
    }

    if ($action === 'change_password') {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        if ($new_password !== $confirm_password) {
            $_SESSION['error'] = 'New passwords do not match!';
        } else {
            $user = $db->fetchOne("SELECT password_hash FROM users WHERE id = ?", [$currentUser['id']]);

            if (password_verify($current_password, $user['password_hash'])) {
                $new_hash = Auth::hashPassword($new_password);

                try {
                    $db->execute("UPDATE users SET password_hash = ? WHERE id = ?", [$new_hash, $currentUser['id']]);
                    $auth->logActivity($currentUser['id'], 'change_password', 'user', $currentUser['id']);
                    $_SESSION['success'] = 'Password changed successfully!';
                } catch (Exception $e) {
                    $_SESSION['error'] = 'Failed to change password: ' . $e->getMessage();
                }
            } else {
                $_SESSION['error'] = 'Current password is incorrect!';
            }
        }

        header('Location: ' . BASE_PATH . '/settings.php');
        exit;
    }
}

// Fetch user details
$user = $db->fetchOne("
    SELECT u.*, r.name as role_name 
    FROM users u 
    JOIN roles r ON u.role_id = r.id 
    WHERE u.id = ?
", [$currentUser['id']]);

// Fetch system statistics
$stats = [
    'total_users' => $db->fetchOne("SELECT COUNT(*) as count FROM users WHERE is_active = 1")['count'],
    'total_warehouses' => $db->fetchOne("SELECT COUNT(*) as count FROM warehouses WHERE is_active = 1")['count'],
    'total_products' => $db->fetchOne("SELECT COUNT(*) as count FROM products WHERE is_active = 1")['count'],
    'total_inventory_value' => $db->fetchOne("SELECT COUNT(*) as count FROM inventory WHERE status = 'available'")['count'],
];

$pageTitle = 'Settings';
include VIEWS_PATH . '/settings.view.php';
