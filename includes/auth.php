<?php
// Session Management & Authorization Middleware Helper

function start_session_safe() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function is_logged_in() {
    start_session_safe();
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function get_current_user_data() {
    start_session_safe();
    if (!is_logged_in()) {
        return null;
    }
    return [
        'id' => $_SESSION['user_id'],
        'username' => $_SESSION['username'] ?? '',
        'role' => $_SESSION['role'] ?? ''
    ];
}

function require_login() {
    start_session_safe();
    if (!is_logged_in()) {
        set_flash_message('warning', 'Silakan login terlebih dahulu untuk mengakses halaman tersebut.');
        header('Location: ' . (defined('BASE_URL') ? BASE_URL : '/') . 'auth/login.php');
        exit;
    }
}

function check_role($allowed_roles = []) {
    require_login();
    $user = get_current_user_data();
    if (!in_array($user['role'], (array)$allowed_roles)) {
        set_flash_message('danger', 'Anda tidak memiliki hak akses untuk halaman tersebut.');
        header('Location: ' . (defined('BASE_URL') ? BASE_URL : '/') . 'index.php');
        exit;
    }
}

function set_flash_message($type, $message) {
    start_session_safe();
    $_SESSION['flash_message'] = [
        'type' => $type, // success, danger, warning, info
        'message' => $message
    ];
}

function get_flash_message() {
    start_session_safe();
    if (isset($_SESSION['flash_message'])) {
        $flash = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $flash;
    }
    return null;
}
