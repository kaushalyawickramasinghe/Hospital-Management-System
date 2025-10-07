<?php
// admin_dashboard.php
$title = "Admin Dashboard";
require_once __DIR__ . '/partials/auth_guard.php';
require_role(['admin']);
require_once __DIR__ . '/partials/header.php';
require_once __DIR__ . '/actions/util.php';
$users = list_users();
?>
<div class="row g-3">
  <div class="col-lg-7">
    <div class="card p-3">
      <h2 class="h5">Users</h2>
      <div class="table-responsive mt-3">
        <table class="table align-middle">
          <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Role</th></tr></thead>
          <tbody>
            <?php foreach ($users as $u): ?>
              <tr>
                <td><?= (int)$u['id'] ?></td>
                <td><?= htmlspecialchars($u['name']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><span class="badge text-bg-info badge-role"><?= htmlspecialchars($u['role']) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="card p-3">
      <h2 class="h5">System Summary</h2>
      <ul class="list-unstyled m-0">
        <li>Total users: <strong><?= count($users) ?></strong></li>
        <li>Total appointments: <strong><?= count_all_appointments() ?></strong></li>
      </ul>
      <div class="small text-secondary mt-2">Seed demo accounts are created via schema.sql</div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>