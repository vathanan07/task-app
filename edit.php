<?php
require 'config.php';
$id = intval($_GET['id'] ?? 0);
if (!$id) {
    header("Location: index.php");
    exit;
}

// fetch
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = :id");
$stmt->execute([':id' => $id]);
$task = $stmt->fetch();
if (!$task) {
    header("Location: index.php");
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $deadline = $_POST['deadline'] ?: null;

    if ($title === '') {
        $errors[] = "Title is required.";
    }

    if (empty($errors)) {
        $upd = $pdo->prepare("UPDATE tasks SET title = :title, description = :description, deadline = :deadline WHERE id = :id");
        $upd->execute([
            ':title' => $title,
            ':description' => $description ?: null,
            ':deadline' => $deadline ?: null,
            ':id' => $id
        ]);
        header("Location: index.php?updated=1");
        exit;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Edit Task</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
  <div class="container">
    <a class="navbar-brand" href="index.php">Task Manager</a>
  </div>
</nav>

<div class="container">
  <div class="card shadow-sm mx-auto" style="max-width:720px">
    <div class="card-body">
      <h5 class="card-title">Edit Task</h5>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
          <ul class="mb-0">
            <?php foreach ($errors as $e): ?><li><?=htmlspecialchars($e)?></li><?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form method="post" novalidate>
        <div class="mb-3">
          <label class="form-label">Title <span class="text-danger">*</span></label>
          <input name="title" class="form-control" value="<?=htmlspecialchars($task['title'])?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" rows="4"><?=htmlspecialchars($task['description'])?></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label">Deadline</label>
          <input type="date" name="deadline" class="form-control" value="<?= htmlspecialchars($task['deadline'])?>">
        </div>
        <div class="d-flex gap-2">
          <button class="btn btn-success">Save</button>
          <a class="btn btn-outline-secondary" href="index.php">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
