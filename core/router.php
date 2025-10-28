<?php
// core/router.php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/functions.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = trim($path, '/');

// If root or index, load home
if ($path === '' || $path === 'index.php') {
    $stmt = $pdo->query("SELECT * FROM pages WHERE slug = 'home' AND status = 'published' LIMIT 1");
    $page = $stmt->fetch();
    if ($page) {
        include __DIR__ . '/../templates/header.php';
        include __DIR__ . '/../templates/page.php';
        include __DIR__ . '/../templates/footer.php';
        exit;
    }
}

// Try to find a page by slug
$slug = basename($path);
$stmt = $pdo->prepare('SELECT * FROM pages WHERE slug = ? AND status = "published" LIMIT 1');
$stmt->execute([$slug]);
$page = $stmt->fetch();

if ($page) {
    include __DIR__ . '/../templates/header.php';
    include __DIR__ . '/../templates/page.php';
    include __DIR__ . '/../templates/footer.php';
    exit;
}

// Not found
http_response_code(404);
include __DIR__ . '/../templates/header.php';
include __DIR__ . '/../templates/404.php';
include __DIR__ . '/../templates/footer.php';
