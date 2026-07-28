<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

start_session_safe();

if (!is_logged_in()) {
    header('Location: ' . BASE_URL . 'auth/login.php');
    exit;
}

$user = get_current_user_data();

// Redirect ke modul masing-masing berdasarkan role
if ($user['role'] === 'Jemaat') {
    header('Location: ' . BASE_URL . 'modules/dashboard/transparansi.php');
} else {
    header('Location: ' . BASE_URL . 'modules/dashboard/index.php');
}
exit;
