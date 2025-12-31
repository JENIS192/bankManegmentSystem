<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/auth.php';
$id = intval($_GET['id'] ?? 0);
$pdo->prepare("UPDATE accounts SET status='closed' WHERE id=?")->execute([$id]);
header("Location: view.php?id=".$id);
exit;