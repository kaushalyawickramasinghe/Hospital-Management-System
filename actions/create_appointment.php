<?php
// actions/create_appointment.php
require_once __DIR__ . '/../partials/auth_guard.php';
require_role(['patient']);
require_once __DIR__ . '/../partials/db.php';

$patient_id = $_SESSION['user']['id'];
$doctor_id = (int)($_POST['doctor_id'] ?? 0);
$appt_datetime = $_POST['appt_datetime'] ?? '';
$reason = trim($_POST['reason'] ?? '');

if (!$doctor_id || !$appt_datetime || !$reason) {
  header('Location: /patient_appointment.php?msg=Missing+fields');
  exit;
}

$stmt = db()->prepare("INSERT INTO appointments (patient_id, doctor_id, appt_datetime, reason) VALUES (?,?,?,?)");
$stmt->bind_param('iiss', $patient_id, $doctor_id, $appt_datetime, $reason);
$stmt->execute();

header('Location: /patient_appointment.php?msg=Appointment+created');
exit;
?>