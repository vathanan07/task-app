<?php
require 'config.php';
header('Content-Type: application/json');

$id = intval($_POST['id'] ?? 0);
if (!$id) {
    echo json_encode(['success' => false, 'msg' => 'Invalid id']);
    exit;
}

$stmt = $pdo->prepare("SELECT status FROM tasks WHERE id = :id");
$stmt->execute([':id' => $id]);
$task = $stmt->fetch();
if (!$task) {
    echo json_encode(['success' => false, 'msg' => 'Task not found']);
    exit;
}
$newStatus = $task['status'] === 'Completed' ? 'Pending' : 'Completed';
$upd = $pdo->prepare("UPDATE tasks SET status = :status WHERE id = :id");
$upd->execute([':status' => $newStatus, ':id' => $id]);
echo json_encode(['success' => true, 'status' => $newStatus]);
