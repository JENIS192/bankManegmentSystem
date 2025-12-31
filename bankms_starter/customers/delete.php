<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/auth.php';
$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("DELETE FROM customers WHERE id=?");
$stmt->execute([$id]);
header("Location: list.php");
exit;
