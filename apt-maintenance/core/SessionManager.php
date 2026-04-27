<?php
class SessionManager {
    
    public static function start() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function set($key, $value) {
        $_SESSION[$key] = $value;
    }

    public static function get($key, $default = null) {
        return $_SESSION[$key] ?? $default;
    }

    public static function isLoggedIn() {
        return self::get('is_logged_in') === true;
    }

    public static function getUserRole() {
        return self::get('user_role');
    }

    public static function destroy() {
        session_unset();
        session_destroy();
    }
}
// Pastikan sesi dimulai di index.php
?>