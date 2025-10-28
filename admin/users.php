<?php
require_once __DIR__ . '/../core/auth.php';
require_login();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/functions.php';

if (isset($_POST['create'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $role = $_POST['role'];
    $stmt = $pdo->prepare('INSERT INTO users (username, password, role) VALUES (?, ?, ?)');
    $stmt->execute([$username, $password, $role]);
    header('Location: /admin/users.php');
    exit;
}

$stmt = $pdo->query('SELECT id, username, role, created_at FROM users ORDER BY created_at DESC');
$users = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Users</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/../templates/header.php'; ?>
<div class="container mt-4">
  <h1>Users</h1>
  <form method="post" class="mb-4">
    <div class="row">
      <div class="col-md-3"><input name="username" class="form-control" placeholder="username" required></div>
      <div class="col-md-3"><input name="password" type="password" class="form-control" placeholder="password" required></div>
      <div class="col-md-2">
        <select name="role" class="form-select"><option value="editor">editor</option><option value="admin">admin</option></select>
      </div>
      <div class="col-md-2"><button name="create" class="btn btn-success">Create</button></div>
    </div>
  </form>

  <table class="table">
    <thead><tr><th>Username</th><th>Role</th><th>Created</th></tr></thead>
    <tbody>
    <?php foreach ($users as $u): ?>
      <tr><td><?php echo e($u['username']); ?></td><td><?php echo e($u['role']); ?></td><td><?php echo e($u['created_at']); ?></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/../templates/footer.php'; ?>
</body>
</html>
