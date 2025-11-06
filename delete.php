<?php
// delete.php
require 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: registrations.php'); exit;
}
$stmt = $pdo->prepare("SELECT resume_path FROM registrations WHERE id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch();
if ($row) {
    if ($row['resume_path']) {
        $path = __DIR__ . '/' . $row['resume_path'];
        if (file_exists($path)) @unlink($path);
    }
    $del = $pdo->prepare("DELETE FROM registrations WHERE id = ?");
    $del->execute([$id]);
}
header('Location: registrations.php');
exit;
