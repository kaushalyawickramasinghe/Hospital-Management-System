<?php
// patient_appointment.php
$title = "Patient Appointments";
require_once __DIR__ . '/partials/auth_guard.php';
require_role(['patient']);
require_once __DIR__ . '/partials/header.php';
require_once __DIR__ . '/partials/auth_guard.php';
require_once __DIR__ . '/actions/util.php';
?>
<div class="row g-4">
  <div class="col-lg-5">
    <div class="card p-3">
      <h2 class="h5">Book a new appointment</h2>
      <form method="post" action="/actions/create_appointment.php">
        <div class="mb-3">
          <label class="form-label">Choose Doctor</label>
          <select class="form-select" name="doctor_id" required>
            <?php
              require_once __DIR__ . '/actions/util.php';
              foreach (list_doctors() as $d) {
                echo '<option value="'.(int)$d['id'].'">'.htmlspecialchars($d['name']).'</option>';
              }
            ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Date & Time</label>
          <input type="datetime-local" class="form-control" name="appt_datetime" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Reason</label>
          <textarea class="form-control" name="reason" rows="3" placeholder="Describe your symptoms" required></textarea>
        </div>
        <button class="btn btn-primary" type="submit">Create Appointment</button>
      </form>
    </div>
  </div>
  <div class="col-lg-7">
    <div class="card p-3">
      <div class="d-flex justify-content-between align-items-center">
        <h2 class="h5 m-0">Your appointments</h2>
      </div>
      <div class="table-responsive mt-3">
        <table class="table align-middle">
          <thead>
            <tr><th>#</th><th>Doctor</th><th>Date</th><th>Status</th><th>Reason</th></tr>
          </thead>
          <tbody>
            <?php foreach (get_patient_appointments($_SESSION['user']['id']) as $row): ?>
              <tr>
                <td><?= (int)$row['id'] ?></td>
                <td><?= htmlspecialchars($row['doctor_name']) ?></td>
                <td><?= htmlspecialchars($row['appt_datetime']) ?></td>
                <td><span class="badge text-bg-secondary"><?= htmlspecialchars($row['status']) ?></span></td>
                <td class="small"><?= htmlspecialchars($row['reason']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>