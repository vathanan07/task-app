<?php
require 'config.php';
$id = intval($_GET['id'] ?? 0);
if (!$id) {
    header("Location: index.php");
    exit;
}

// for  delete
$stmt = $pdo->prepare("DELETE FROM tasks WHERE id = :id");
$stmt->execute([':id' => $id]);
header("Location: index.php?deleted=1");
exit;
