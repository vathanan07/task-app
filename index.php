<?php
require 'config.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $deadline = $_POST['deadline'] ?? null;

    if ($title === '') {
        $errors[] = "Title is required.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO tasks (title, description, deadline) VALUES (:title, :description, :deadline)");
        $stmt->execute([
            ':title' => $title,
            ':description' => $description ?: null,
            ':deadline' => $deadline ?: null
        ]);
        header("Location: index.php?created=1");
        exit;
    }
}


$search = trim($_GET['search'] ?? '');
$statusFilter = $_GET['status'] ?? 'all';
$order = 'deadline IS NULL, deadline ASC, created_at DESC'; // tasks without deadline appear later

$where = [];
$params = [];

if ($search !== '') {
    $where[] = "(title LIKE :q OR description LIKE :q)";
    $params[':q'] = "%$search%";
}
if ($statusFilter === 'pending') {
    $where[] = "status = 'Pending'";
} elseif ($statusFilter === 'completed') {
    $where[] = "status = 'Completed'";
}

$sql = "SELECT * FROM tasks";
if ($where) {
    $sql .= " WHERE " . implode(' AND ', $where);
}
$sql .= " ORDER BY $order";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tasks = $stmt->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Task Manager</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
 
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/style.css" rel="stylesheet">
  <script src="https://kit.fontawesome.com/a2d9b97f5a.js" crossorigin="anonymous"></script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-secondary mb-4">
  <div class="container">
    <a class="navbar-brand" href="index.php">E-Task Manager</a>
  </div>
</nav>

<div class="container">
  <?php if (!empty($errors)): ?>
      <div class="alert alert-danger">
          <ul class="mb-0">
              <?php foreach ($errors as $e): ?>
                  <li><?=htmlspecialchars($e)?></li>
              <?php endforeach; ?>
          </ul>
      </div>
  <?php endif; ?>

  <?php if (isset($_GET['created'])): ?>
      <div class="alert alert-success">Task created successfully.</div>
  <?php endif; ?>
  <?php if (isset($_GET['updated'])): ?>
      <div class="alert alert-success">Task updated successfully.</div>
  <?php endif; ?>
  <?php if (isset($_GET['deleted'])): ?>
      <div class="alert alert-success">Task deleted successfully.</div>
  <?php endif; ?>

  <div class="row g-4">
    <!-- Create Form -->
    <div class="col-lg-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Create Task</h5>
          <form method="post" id="createForm" novalidate>
            <input type="hidden" name="action" value="create">
            <div class="mb-3">
              <label class="form-label">Title <span class="text-danger">*</span></label>
              <input required name="title" class="form-control" maxlength="255" placeholder="Task title">
            </div>
            <div class="mb-3">
              <label class="form-label">Description</label>
              <textarea name="description" rows="3" class="form-control" placeholder="Optional"></textarea>
            </div>
            <div class="mb-3">
              <label class="form-label">Deadline</label>
              <input type="date" name="deadline" class="form-control">
            </div>
            <div class="d-grid">
              <button class="btn btn-primary">Add Task</button>
            </div>
          </form>
        </div>
      </div>

    
    </div>

    <!-- Task List -->
    <div class="col-lg-8">
      <div class="card shadow-sm">
        <div class="card-body">
          <div class="d-flex mb-3 gap-2 flex-column flex-md-row justify-content-between">
            <form class="d-flex" method="get" role="search">
              <input class="form-control me-2" name="search" placeholder="Search by title or description" value="<?=htmlspecialchars($search)?>">
              <select class="form-select me-2" name="status" onchange="this.form.submit()">
                <option value="all" <?= $statusFilter==='all' ? 'selected' : '' ?>>All</option>
                <option value="pending" <?= $statusFilter==='pending' ? 'selected' : '' ?>>Pending</option>
                <option value="completed" <?= $statusFilter==='completed' ? 'selected' : '' ?>>Completed</option>
              </select>
              <button class="btn btn-outline-secondary" type="submit">Search</button>
            </form>

            <div>
              <a href="index.php" class="btn btn-outline-primary">Reset</a>
            </div>
          </div>

          <?php if (count($tasks) === 0): ?>
              <div class="text-center py-5 text-muted">No tasks found.</div>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table align-middle">
                <thead>
                  <tr>
                    <th style="width:48px"></th>
                    <th>Title</th>
                    <th>Description</th>
                    <th style="width:130px">Deadline</th>
                    <th style="width:110px">Status</th>
                    <th style="width:150px">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($tasks as $task): 
                    $deadline = $task['deadline'];
                    $today = date('Y-m-d');
                    $rowClass = '';
                    if ($task['status'] === 'Completed') $rowClass = 'table-success';
                    else if ($deadline && $deadline < $today) $rowClass = 'table-danger';
                    else if ($deadline && $deadline === $today) $rowClass = 'table-warning';
                  ?>
                    <tr class="<?= $rowClass ?>">
                      <td>
                        <input class="form-check-input toggle-complete" data-id="<?= $task['id'] ?>" type="checkbox" <?= $task['status'] === 'Completed' ? 'checked' : '' ?>>
                      </td>
                      <td><?= htmlspecialchars($task['title']) ?></td>
                      <td><?= nl2br(htmlspecialchars($task['description'])) ?></td>
                      <td><?= $task['deadline'] ? htmlspecialchars($task['deadline']) : '<span class="text-muted">—</span>' ?></td>
                      <td><?= htmlspecialchars($task['status']) ?></td>
                      <td>
                        <a href="edit.php?id=<?= $task['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="fa fa-pen"></i> Edit</a>
                        <a href="delete.php?id=<?= $task['id'] ?>" class="btn btn-sm btn-outline-danger btn-delete"><i class="fa fa-trash"></i> Delete</a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div> 
</div> 

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/script.js"></script>
</body>
</html>
