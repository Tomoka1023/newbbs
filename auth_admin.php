<?php
// /app/auth_admin.php
// 管理者用セッションヘルパー

function ensure_session(): void {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
}

function admin_login(int $admin_id): void {
    ensure_session();
    // セッション固定化対策
    if (function_exists('session_regenerate_id')) {
        session_regenerate_id(true);
    }
    $_SESSION['admin_id'] = $admin_id;
}

function admin_logged_in(): bool {
    ensure_session();
    return !empty($_SESSION['admin_id']);
}

function current_admin_id(): ?int {
    ensure_session();
    return $_SESSION['admin_id'] ?? null;
}

function require_admin(): void {
    ensure_session();
    if (empty($_SESSION['admin_id'])) {
        header('Location: /newbbs/admin/login.php');
        exit;
    }
}

function admin_logout(): void {
    ensure_session();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}
?>