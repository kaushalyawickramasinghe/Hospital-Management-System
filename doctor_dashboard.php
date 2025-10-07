<?php
// doctor_dashboard.php
$title = "Doctor Dashboard";
require_once __DIR__ . '/partials/auth_guard.php';
require_role(['doctor']);
require_once __DIR__ . '/partials/header.php';
require_once __DIR__ . '/actions/util.php';
$appointments = get_doctor_appointments($_SESSION['user']['id']);
?>
<div class="row g-3">
  <div class="col-12">
    <div class="card p-3">
      <h2 class="h5">Today's & Upcoming Appointments</h2>
      <div class="table-responsive mt-3">
        <table class="table align-middle">
          <thead><tr><th>#</th><th>Patient</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
          <tbody>
            <?php foreach ($appointments as $row): ?>
              <tr>
                <td><?= (int)$row['id'] ?></td>
                <td><?= htmlspecialchars($row['patient_name']) ?></td>
                <td><?= htmlspecialchars($row['appt_datetime']) ?></td>
                <td><span class="badge text-bg-secondary"><?= htmlspecialchars($row['status']) ?></span></td>
                <td>
                  <form class="d-flex gap-2" method="post" action="/actions/update_status.php">
                    <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                    <select class="form-select form-select-sm" name="status">
                      <?php foreach (['pending','confirmed','completed','cancelled'] as $s): ?>
                        <option value="<?= $s ?>" <?= $row['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                      <?php endforeach; ?>
                    </select>
                    <button class="btn btn-sm btn-primary" type="submit">Update</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>