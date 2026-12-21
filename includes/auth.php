<?php
session_start();
require_once __DIR__ . '/../config/db.php';

define('BASE', '/boarding-finder');   // htdocs folder name

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function redirect($path) { header('Location: ' . BASE . $path); exit; }

function flash($msg, $type = 'success') { $_SESSION['flash'] = [$msg, $type]; }

// CSRF protection
function csrf_field() {
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
function check_csrf() {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '') || empty($_POST['csrf'])) {
        http_response_code(400);
        exit('Invalid request.');
    }
}

// Reads the user from the database, so deleted or changed accounts take effect at once
function current_user() {
    global $conn;
    if (empty($_SESSION['user_id'])) return null;
    $stmt = $conn->prepare('SELECT id, name, email, role FROM users WHERE id = ?');
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function requireLogin() {
    $user = current_user();
    if (!$user) redirect('/login.php');
    return $user;
}

// Usage: requireRole('admin');  or  requireRole('owner', 'admin');
function requireRole(...$roles) {
    $user = requireLogin();
    if (!in_array($user['role'], $roles, true)) {
        http_response_code(403);
        exit('Access denied.');
    }
    return $user;
}
