<?php
// index.php (Homepage)
$title = "Home";
include __DIR__ . '/partials/header.php';
?>
<div class="p-5 mb-4 hero">
  <div class="container-fluid py-5">
    <div class="row align-items-center g-4">
      <div class="col-lg-6">
        <h1 class="display-5 fw-bold">Feel Better About Finding Health Care</h1>
        <p class="col-lg-10 fs-5 text-secondary">
          Discover trusted doctors, book appointments online, and manage care in one place.
        </p>
        <a href="/patient_appointment.php" class="btn btn-primary btn-lg">Book an Appointment</a>
      </div>
      <div class="col-lg-6">
        <div class="card p-4">
          <div class="row g-3">
            <div class="col-6">
              <div class="p-3 bg-white border rounded-4 h-100">
                <div class="fw-semibold">Fast Booking</div>
                <div class="small text-secondary">Choose a doctor and time slot</div>
              </div>
            </div>
            <div class="col-6">
              <div class="p-3 bg-white border rounded-4 h-100">
                <div class="fw-semibold">Secure</div>
                <div class="small text-secondary">Your data is protected</div>
              </div>
            </div>
            <div class="col-6">
              <div class="p-3 bg-white border rounded-4 h-100">
                <div class="fw-semibold">Reminders</div>
                <div class="small text-secondary">Get email notifications</div>
              </div>
            </div>
            <div class="col-6">
              <div class="p-3 bg-white border rounded-4 h-100">
                <div class="fw-semibold">Telemedicine</div>
                <div class="small text-secondary">Join virtual visits</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-md-4">
    <div class="card p-3">
      <div class="fw-bold">Patient</div>
      <div class="text-secondary small mb-2">Book, track and manage appointments</div>
      <a class="btn btn-outline-primary btn-sm" href="/patient_appointment.php">Open</a>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card p-3">
      <div class="fw-bold">Doctor</div>
      <div class="text-secondary small mb-2">See schedule and update status</div>
      <a class="btn btn-outline-primary btn-sm" href="/doctor_dashboard.php">Open</a>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card p-3">
      <div class="fw-bold">Admin</div>
      <div class="text-secondary small mb-2">Manage users and system</div>
      <a class="btn btn-outline-primary btn-sm" href="/admin_dashboard.php">Open</a>
    </div>
  </div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>