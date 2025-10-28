<?php
require_once __DIR__ . '/../core/auth.php';
require_login();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/functions.php';

$stmt = $pdo->query('SELECT p.*, u.username AS author FROM pages p LEFT JOIN users u ON p.author_id = u.id ORDER BY p.created_at DESC');
$pages = $stmt->fetchAll();

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Manage Pages</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/../templates/header.php'; ?>
<div class="container mt-4">
  <h1>Pages <a href="/admin/edit-page.php" class="btn btn-sm btn-success">New</a></h1>
  <table class="table">
    <thead><tr><th>Title</th><th>Slug</th><th>Status</th><th>Author</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($pages as $p): ?>
      <tr>
        <td><?php echo e($p['title']); ?></td>
        <td><?php echo e($p['slug']); ?></td>
        <td><?php echo e($p['status']); ?></td>
        <td><?php echo e($p['author']); ?></td>
        <td>
          <a href="/admin/edit-page.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
          <a href="/admin/pages.php?delete=<?php echo $p['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare('DELETE FROM pages WHERE id = ?');
    $stmt->execute([$id]);
    header('Location: /admin/pages.php');
    exit;
}
include __DIR__ . '/../templates/footer.php';
?>
</body>
</html>
