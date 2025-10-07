<?php
// actions/util.php
require_once __DIR__ . '/../partials/db.php';

function list_users() {
  $rows = [];
  $res = db()->query("SELECT id, name, email, role FROM users ORDER BY id ASC");
  while ($row = $res->fetch_assoc()) $rows[] = $row;
  return $rows;
}

function list_doctors() {
  $rows = [];
  $res = db()->query("SELECT id, name FROM users WHERE role='doctor' ORDER BY name");
  while ($row = $res->fetch_assoc()) $rows[] = $row;
  return $rows;
}

function get_patient_appointments($patient_id) {
  $sql = "SELECT a.id, a.appt_datetime, a.status, a.reason, u.name AS doctor_name
          FROM appointments a
          JOIN users u ON u.id = a.doctor_id
          WHERE a.patient_id = ?
          ORDER BY a.appt_datetime DESC";
  $stmt = db()->prepare($sql);
  $stmt->bind_param('i', $patient_id);
  $stmt->execute();
  $res = $stmt->get_result();
  $rows = [];
  while ($row = $res->fetch_assoc()) $rows[] = $row;
  return $rows;
}

function get_doctor_appointments($doctor_id) {
  $sql = "SELECT a.id, a.appt_datetime, a.status, u.name AS patient_name
          FROM appointments a
          JOIN users u ON u.id = a.patient_id
          WHERE a.doctor_id = ?
          ORDER BY a.appt_datetime ASC";
  $stmt = db()->prepare($sql);
  $stmt->bind_param('i', $doctor_id);
  $stmt->execute();
  $res = $stmt->get_result();
  $rows = [];
  while ($row = $res->fetch_assoc()) $rows[] = $row;
  return $rows;
}

function count_all_appointments() {
  $res = db()->query("SELECT COUNT(*) AS c FROM appointments");
  $row = $res->fetch_assoc();
  return (int)$row['c'];
}
?>