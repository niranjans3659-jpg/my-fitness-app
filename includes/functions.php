<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config.php';

function base_path() {
    return rtrim(APP_BASE_PATH, '/');
}

function url($path = '') {
    $path = ltrim((string) $path, '/');
    $base = ltrim(base_path(), '/');
    if ($base !== '' && ($path === $base || strpos($path, $base . '/') === 0)) {
        $path = substr($path, strlen($base));
        $path = ltrim($path, '/');
    }
    return base_path() . ($path !== '' ? '/' . $path : '');
}

function asset($path) {
    return url('assets/' . ltrim((string) $path, '/'));
}

function isLoggedIn() {
    return !empty($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function redirect($path = '') {
    header('Location: ' . url($path));
    exit();
}

function sanitize($data) {
    return htmlspecialchars(trim((string) $data), ENT_QUOTES, 'UTF-8');
}

function current_page_is($page) {
    $current = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
    return $current === $page ? 'active' : '';
}

function formatTime($time) {
    return date('g:i A', strtotime($time));
}
