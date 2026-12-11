<?php
// Session based login helpers.
class Auth {
    public static function start() {
        session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
        session_start();
        // Automatic logout after a period of inactivity
        if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > SESSION_TIMEOUT) {
            $_SESSION = [];
            flash('error', 'Your session expired. Please log in again.');
        }
        $_SESSION['last_activity'] = time();
    }

    public static function login($userId) {
        session_regenerate_id(true);           // prevents session fixation
        $_SESSION['user_id'] = (int)$userId;
    }

    public static function logout() {
        $_SESSION = [];
        session_regenerate_id(true);
    }

    public static function check() {
        return !empty($_SESSION['user_id']);
    }

    public static function user() {
        static $user = false;
        if ($user === false) {
            $user = self::check() ? UserModel::find($_SESSION['user_id']) : null;
            if (!$user) { $user = null; }
        }
        return $user;
    }

    // Must be logged in (and optionally have one of the given roles)
    public static function requireLogin() {
        $user = self::user();
        if (!$user) {
            flash('error', 'Please log in first.');
            redirect('auth/login');
        }
        return $user;
    }

    public static function requireRole($roles) {
        $user = self::requireLogin();
        if (!in_array($user['role'], $roles, true)) {
            show_error(403);
        }
        return $user;
    }
}
