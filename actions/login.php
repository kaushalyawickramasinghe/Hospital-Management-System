<?php
// actions/login.php
require_once __DIR__ . '/../partials/auth_guard.php';
require_once __DIR__ . '/../partials/db.php';

$email = trim($_POST['email'] ?? '');
$pass = $_POST['password'] ?? '';

if (!$email || !$pass) {
  header('Location: /login.php?msg=Missing+credentials'); exit;
}

$stmt = db()->prepare("SELECT id, name, email, password, role FROM users WHERE email = ? LIMIT 1");
$stmt->bind_param('s', $email);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();

if ($user) {
  $hash = $user['password'];
  $ok = false;
  if (str_starts_with($hash, '$2y$') || str_starts_with($hash, '$2b$')) {
    $ok = password_verify($pass, $hash);
  } else {
    // Plain text fallback for initial seed; replace with hashed passwords ASAP.
    $ok = hash_equals($hash, $pass);
  }
  if ($ok) {
    $_SESSION['user'] = ['id'=>$user['id'], 'name'=>$user['name'], 'email'=>$user['email'], 'role'=>$user['role']];
    // Redirect by role
    if ($user['role'] === 'patient') header('Location: /patient_appointment.php');
    elseif ($user['role'] === 'doctor') header('Location: /doctor_dashboard.php');
    elseif ($user['role'] === 'admin') header('Location: /admin_dashboard.php');
    else header('Location: /index.php');
    exit;
  }
}

header('Location: /login.php?msg=Invalid+credentials'); exit;
?>