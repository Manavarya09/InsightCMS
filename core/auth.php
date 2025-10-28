<?php
// core/auth.php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/functions.php';

function require_login(){
    if (!isset($_SESSION['user_id'])) {
        header('Location: /admin/login.php');
        exit;
    }
}

function require_role($role){
    global $pdo;
    if (!isset($_SESSION['user_id'])) {
        header('Location: /admin/login.php');
        exit;
    }
    $stmt = $pdo->prepare('SELECT role FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $r = $stmt->fetchColumn();
    if ($r !== $role && $r !== 'admin') {
        http_response_code(403);
        echo 'Forbidden';
        exit;
    }
}
