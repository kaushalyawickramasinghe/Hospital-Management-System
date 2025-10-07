<?php
// login.php
$title = "Login";
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!empty($_SESSION['user'])) { header('Location: /index.php'); exit; }
include __DIR__ . '/partials/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="card p-4">
      <h2 class="h4 mb-3">Welcome back</h2>
      <form method="post" action="/actions/login.php" class="needs-validation" novalidate>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" name="email" required>
          <div class="invalid-feedback">Please enter your email</div>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" class="form-control" name="password" required>
          <div class="invalid-feedback">Password is required</div>
        </div>
        <button class="btn btn-primary w-100" type="submit">Login</button>
        <p class="small text-secondary mt-2">Demo users: patient@ / doctor@ / admin@ example.com with password: password</p>
      </form>
    </div>
  </div>
</div>
<script>
(() => {
  'use strict'
  const forms = document.querySelectorAll('.needs-validation')
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault()
        event.stopPropagation()
      }
      form.classList.add('was-validated')
    }, false)
  })
})()
</script>
<?php include __DIR__ . '/partials/footer.php'; ?>