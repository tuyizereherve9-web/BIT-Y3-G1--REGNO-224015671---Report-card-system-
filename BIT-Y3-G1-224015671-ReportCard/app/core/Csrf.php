<?php
// CSRF protection: a random token is stored in the session and must come back with every POST.
class Csrf {
    public static function token() {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    public static function field() {
        return '<input type="hidden" name="csrf" value="' . e(self::token()) . '">';
    }

    public static function verify() {
        $sent = isset($_POST['csrf']) ? $_POST['csrf'] : '';
        if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $sent)) {
            http_response_code(400);
            die('Invalid or missing security token. Go back, refresh the page and try again.');
        }
    }
}
