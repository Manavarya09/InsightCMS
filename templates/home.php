<?php
// templates/home.php
if (!isset($page)) {
    $stmt = $pdo->query("SELECT * FROM pages WHERE slug = 'home' AND status = 'published' LIMIT 1");
    $page = $stmt->fetch();
}
?>
<div class="container">
  <h1><?php echo e($page['title'] ?? 'Welcome'); ?></h1>
  <div><?php echo $page['content'] ?? '<p>Create a Home page from admin.</p>'; ?></div>
</div>
