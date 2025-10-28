<?php
require_once __DIR__ . '/../core/auth.php';
require_login();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/functions.php';

$id = $_GET['id'] ?? null;
$page = null;
if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM pages WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $page = $stmt->fetch();
}

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';
    $status = $_POST['status'] ?? 'draft';
    $slug = slugify($title);
    $user = current_user($pdo);
    if ($id) {
        $stmt = $pdo->prepare('UPDATE pages SET title = ?, slug = ?, content = ?, status = ? WHERE id = ?');
        $stmt->execute([$title, $slug, $content, $status, $id]);
    } else {
        $stmt = $pdo->prepare('INSERT INTO pages (title, slug, content, author_id, status) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$title, $slug, $content, $user['id'], $status]);
        $id = $pdo->lastInsertId();
    }
    header('Location: /admin/pages.php');
    exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?php echo $page ? 'Edit' : 'Create'; ?> Page</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
  <script>
  tinymce.init({
    selector: '#content',
    height: 400,
    menubar: false
  });
  </script>
</head>
<body>
<?php include __DIR__ . '/../templates/header.php'; ?>
<div class="container mt-4">
  <h1><?php echo $page ? 'Edit' : 'Create'; ?> Page</h1>
  <form method="post">
    <div class="mb-3">
      <label class="form-label">Title</label>
      <input name="title" class="form-control" value="<?php echo e($page['title'] ?? ''); ?>">
    </div>
    <div class="mb-3">
      <label class="form-label">Content</label>
      <textarea id="content" name="content"><?php echo e($page['content'] ?? ''); ?></textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Status</label>
      <select name="status" class="form-select">
        <option value="draft" <?php if (($page['status'] ?? '')==='draft') echo 'selected'; ?>>Draft</option>
        <option value="published" <?php if (($page['status'] ?? '')==='published') echo 'selected'; ?>>Published</option>
      </select>
    </div>
    <button class="btn btn-primary">Save</button>
  </form>
</div>
<?php include __DIR__ . '/../templates/footer.php'; ?>
</body>
</html>
