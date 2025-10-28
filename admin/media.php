<?php
require_once __DIR__ . '/../core/auth.php';
require_login();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/functions.php';

$upload_dir = __DIR__ . '/../uploads/';
$url_base = '/uploads/';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $f = $_FILES['file'];
    if ($f['error'] === UPLOAD_ERR_OK) {
        $name = basename($f['name']);
        $target = $upload_dir . $name;
        move_uploaded_file($f['tmp_name'], $target);
        $stmt = $pdo->prepare('INSERT INTO media (filename, filepath, uploaded_by) VALUES (?, ?, ?)');
        $user = current_user($pdo);
        $stmt->execute([$name, 'uploads/' . $name, $user['id'] ?? null]);
        header('Location: /admin/media.php');
        exit;
    }
}

$stmt = $pdo->query('SELECT * FROM media ORDER BY uploaded_at DESC');
$media = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Media</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/../templates/header.php'; ?>
<div class="container mt-4">
  <h1>Media</h1>
  <form method="post" enctype="multipart/form-data" class="mb-3">
    <input type="file" name="file" class="form-control" required>
    <button class="btn btn-primary mt-2">Upload</button>
  </form>

  <div class="row">
  <?php foreach ($media as $m): ?>
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="/<?php echo e($m['filepath']); ?>" class="card-img-top" style="max-height:200px;object-fit:cover">
        <div class="card-body">
          <p class="card-text small"><?php echo e($m['filename']); ?></p>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
  </div>
</div>
<?php include __DIR__ . '/../templates/footer.php'; ?>
</body>
</html>
