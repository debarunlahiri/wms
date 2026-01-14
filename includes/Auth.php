<?php
/**
 * Authentication and Session Management
 */
class Auth
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->startSession();
    }

    private function startSession()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_name(SESSION_NAME);
            session_start();

            // Regenerate session ID periodically
            if (!isset($_SESSION['created'])) {
                $_SESSION['created'] = time();
            } else if (time() - $_SESSION['created'] > 1800) {
                session_regenerate_id(true);
                $_SESSION['created'] = time();
            }
        }
    }

    public function login($username, $password)
    {
        $sql = "SELECT u.*, r.name as role_name, r.permissions 
                FROM users u 
                JOIN roles r ON u.role_id = r.id 
                WHERE u.username = ? AND u.is_active = 1";

        $user = $this->db->fetchOne($sql, [$username]);

        if ($user && password_verify($password, $user['password_hash'])) {
            // Update last login
            $this->db->execute("UPDATE users SET last_login = NOW() WHERE id = ?", [$user['id']]);

            // Set session data
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role_id'] = $user['role_id'];
            $_SESSION['role_name'] = $user['role_name'];
            $_SESSION['permissions'] = json_decode($user['permissions'], true);
            $_SESSION['logged_in'] = true;

            // Log activity
            $this->logActivity($user['id'], 'login', 'user', $user['id']);

            return true;
        }

        return false;
    }

    public function logout()
    {
        if (isset($_SESSION['user_id'])) {
            $this->logActivity($_SESSION['user_id'], 'logout', 'user', $_SESSION['user_id']);
        }

        session_unset();
        session_destroy();

        return true;
    }

    public function isLoggedIn()
    {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    public function requireLogin()
    {
        if (!$this->isLoggedIn()) {
            header('Location: ' . BASE_PATH . '/login.php');
            exit;
        }
    }

    public function hasPermission($permission)
    {
        if (!$this->isLoggedIn()) {
            return false;
        }

        $permissions = $_SESSION['permissions'] ?? [];

        // Super admin has all permissions
        if (in_array('all', $permissions)) {
            return true;
        }

        // Check for specific permission
        if (in_array($permission, $permissions)) {
            return true;
        }

        // Check for wildcard permissions (e.g., "warehouse.*")
        foreach ($permissions as $perm) {
            if (strpos($perm, '*') !== false) {
                $pattern = str_replace('*', '.*', $perm);
                if (preg_match('/^' . $pattern . '$/', $permission)) {
                    return true;
                }
            }
        }

        return false;
    }

    public function requirePermission($permission)
    {
        if (!$this->hasPermission($permission)) {
            http_response_code(403);
            die('Access denied. You do not have permission to access this resource.');
        }
    }

    public function getCurrentUser()
    {
        if (!$this->isLoggedIn()) {
            return null;
        }

        return [
            'id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'full_name' => $_SESSION['full_name'],
            'role_id' => $_SESSION['role_id'],
            'role_name' => $_SESSION['role_name']
        ];
    }

    public function logActivity($userId, $action, $entityType = null, $entityId = null, $oldValues = null, $newValues = null)
    {
        $sql = "INSERT INTO activity_logs (user_id, action, entity_type, entity_id, old_values, new_values, ip_address, user_agent) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $params = [
            $userId,
            $action,
            $entityType,
            $entityId,
            $oldValues ? json_encode($oldValues) : null,
            $newValues ? json_encode($newValues) : null,
            $_SERVER['REMOTE_ADDR'] ?? null,
            $_SERVER['HTTP_USER_AGENT'] ?? null
        ];

        $this->db->execute($sql, $params);
    }

    public static function hashPassword($password)
    {
        return password_hash($password, HASH_ALGO, ['cost' => HASH_COST]);
    }
}
