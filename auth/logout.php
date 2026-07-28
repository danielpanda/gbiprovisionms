<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

start_session_safe();

$_SESSION = array();

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();

// Redirect dengan pesan flash
start_session_safe();
set_flash_message('info', 'Anda telah berhasil logout.');
header('Location: ' . BASE_URL . 'auth/login.php');
exit;
