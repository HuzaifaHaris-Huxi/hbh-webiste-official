<?php
/**
 * Authentication Helper
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if user is logged in
 * If not, redirect to login page
 */
function check_login() {
    $prefix = (basename(dirname($_SERVER['PHP_SELF'])) === 'actions') ? '../' : '';

    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        // Redirect to login page
        header("Location: " . $prefix . "login.php");
        exit;
    }

    // Session timeout check (15 minutes = 900 seconds)
    $timeout = 900;
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout)) {
        // Clear session data
        $_SESSION = array();
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        
        header("Location: " . $prefix . "login.php?message=session_expired");
        exit;
    }

    $_SESSION['last_activity'] = time(); // Update activity timestamp
}

/**
 * Check if user is already logged in (used on login page)
 */
function redirect_if_logged_in() {
    if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
        // Double-check if the session has expired before redirecting
        $timeout = 900;
        if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout)) {
            $_SESSION = array();
            if (ini_get("session.use_cookies")) {
                $params = session_get_cookie_params();
                setcookie(session_name(), '', time() - 42000,
                    $params["path"], $params["domain"],
                    $params["secure"], $params["httponly"]
                );
            }
            session_destroy();
            return;
        }
        header("Location: index.php");
        exit;
    }
}
?>
