<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/auth.php';
$id = intval($_GET['id'] ?? 0);
$action = $_GET['action'] ?? '';
$user_id = $_SESSION['user']['id'] ?? null;

$l = $pdo->prepare("SELECT * FROM loans WHERE id=?");
$l->execute([$id]);
$l = $l->fetch();
if(!$l) die("Loan not found");

if ($action === 'approve') {
    $stmt = $pdo->prepare("UPDATE loans SET status='approved', approved_by=? WHERE id=?");
    $stmt->execute([$user_id,$id]);
} elseif ($action === 'reject') {
    $stmt = $pdo->prepare("UPDATE loans SET status='rejected', approved_by=? WHERE id=?");
    $stmt->execute([$user_id,$id]);
}
header("Location: list.php");
exit;