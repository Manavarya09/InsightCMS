<?php
require_once __DIR__ . '/../core/auth.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/functions.php';

require_login();
$user = current_user($pdo);

$stmt = $pdo->query('SELECT COUNT(*) FROM pages');
$total_pages = $stmt->fetchColumn();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>InsightCMS — Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/../templates/header.php'; ?>
<div class="container mt-4">
  <h1>Dashboard</h1>
  <p>Welcome, <?php echo e($user['username']); ?> — role: <?php echo e($user['role']); ?></p>
  <div class="row">
    <div class="col-md-4">
      <div class="card p-3">
        <h5>Total Pages</h5>
        <h2><?php echo e($total_pages); ?></h2>
      </div>
    </div>
    <div class="col-md-8">
      <div class="card p-3">
        <h5>Quick Actions</h5>
        <a href="/admin/pages.php" class="btn btn-sm btn-outline-primary">Manage Pages</a>
        <a href="/admin/edit-page.php" class="btn btn-sm btn-outline-success">Create Page</a>
        <a href="/admin/media.php" class="btn btn-sm btn-outline-secondary">Media</a>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../templates/footer.php'; ?>
</body>
</html>
