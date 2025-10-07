<?php
// actions/update_status.php
require_once __DIR__ . '/../partials/auth_guard.php';
require_role(['doctor', 'admin']);
require_once __DIR__ . '/../partials/db.php';

$id = (int)($_POST['id'] ?? 0);
$status = $_POST['status'] ?? 'pending';
$allowed = ['pending','confirmed','completed','cancelled'];
if (!$id || !in_array($status, $allowed)) {
  header('Location: /doctor_dashboard.php?msg=Invalid+request');
  exit;
}

$stmt = db()->prepare("UPDATE appointments SET status=? WHERE id=?");
$stmt->bind_param('si', $status, $id);
$stmt->execute();

$dest = $_SESSION['user']['role'] === 'admin' ? '/admin_dashboard.php' : '/doctor_dashboard.php';
header('Location: ' . $dest . '?msg=Status+updated');
exit;
?>