<?php
// public/sitemap.php
require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

$base = (isset($_SERVER['HTTP_HOST']) ? 'http://'.$_SERVER['HTTP_HOST'] : 'http://example.com');

$stmt = $pdo->query("SELECT slug, updated_at, created_at FROM pages WHERE status = 'published'");
while ($row = $stmt->fetch()) {
    $loc = rtrim($base, '/') . '/' . $row['slug'];
    echo "  <url>\n";
    echo "    <loc>" . htmlspecialchars($loc) . "</loc>\n";
    $date = $row['updated_at'] ?: $row['created_at'];
    echo "    <lastmod>" . date('c', strtotime($date)) . "</lastmod>\n";
    echo "  </url>\n";
}

echo '</urlset>';
