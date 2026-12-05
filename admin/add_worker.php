<?php
require_once "../includes/auth.php";
require_once "../config.php";
require_role('admin');

$page_title = "Add Worker";
$page_subtitle = "Register a new worker account";

$message = "";
$message_type = "";

if (isset($_POST['save'])) {
    verify_csrf($_POST['csrf_token'] ?? '');

    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || $phone === '' || $email === '' || $password === '') {
        $message = "All fields are required.";
        $message_type = "error";
    } else {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("INSERT INTO workers (name, phone, email, password, role) VALUES (?, ?, ?, ?, 'worker')");
        $stmt->bind_param("ssss", $name, $phone, $email, $hashed_password);

        if ($stmt->execute()) {
            $message = "Worker added successfully!";
            $message_type = "success";
        } else {
            $message = "Failed to add worker. Email may already exist.";
            $message_type = "error";
        }
        $stmt->close();
    }
}

ob_start();
?>

<div class="section-header">
  <div>
    <h2 class="section-title">Add New Worker</h2>
    <p class="section-subtitle">Create a worker account with role and site access</p>
  </div>
  <a href="view_workers.php" class="btn btn-secondary">
    <i class="fas fa-arrow-left"></i> Back to Workers
  </a>
</div>

<?php if ($message): ?>
<div class="alert alert-<?= $message_type === 'success' ? 'success' : 'error' ?>">
  <i class="fas fa-<?= $message_type === 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
  <?= htmlspecialchars($message) ?>
</div>
<?php endif; ?>

<div class="row" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap:2rem;">
  <div class="section">
    <form method="POST">
      <?= csrf_field() ?>

      <div class="form-group">
        <label class="form-label">Full Name</label>
        <input type="text" name="name" class="form-control"
               placeholder="Enter full name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
      </div>

      <div class="form-group">
        <label class="form-label">Phone Number</label>
        <input type="tel" name="phone" class="form-control"
               placeholder="Enter phone number" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required>
      </div>

      <div class="form-group">
        <label class="form-label">Email Address</label>
        <input type="email" name="email" class="form-control"
               placeholder="Enter email address" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
      </div>

      <div class="form-group">
        <label class="form-label">Password</label>
        <div class="password-wrapper">
          <input type="password" name="password" class="form-control" id="regPassword"
                 placeholder="Create password" required>
          <button type="button" class="toggle-password" onclick="togglePassword()">
            <i class="fas fa-eye" id="regToggleIcon"></i>
          </button>
        </div>
        <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.375rem;">
          Password will be securely hashed before storage.
        </p>
      </div>

      <button type="submit" name="save" class="btn btn-primary w-full">
        <i class="fas fa-user-plus"></i> Register Worker
      </button>
    </form>
  </div>

  <div class="section">
    <div style="background:var(--slate-50); border:1px solid var(--slate-200); border-radius:var(--radius-lg); padding:1.5rem; height:fit-content;">
      <h3 style="color:var(--text-main); font-size:1.125rem; margin-bottom:1rem;">Worker Information</h3>
      <ul style="color:var(--text-muted); line-height:1.8;">
        <li><i class="fas fa-user" style="color:var(--primary); margin-right:0.5rem;"></i> Workers can log in to view their assigned tasks.</li>
        <li><i class="fas fa-tasks" style="color:var(--primary); margin-right:0.5rem;"></i> Admins can assign tasks with due dates and sites.</li>
        <li><i class="fas fa-check-circle" style="color:var(--primary); margin-right:0.5rem;"></i> Workers mark tasks as completed when done.</li>
        <li><i class="fas fa-shield-alt" style="color:var(--primary); margin-right:0.5rem;"></i> Passwords are securely hashed using bcrypt.</li>
      </ul>
    </div>
  </div>
</div>

<script>
  function togglePassword() {
    const pass = document.getElementById('regPassword');
    const icon = document.getElementById('regToggleIcon');
    if (pass.type === 'password') {
      pass.type = 'text';
      icon.classList.remove('fa-eye');
      icon.classList.add('fa-eye-slash');
    } else {
      pass.type = 'password';
      icon.classList.remove('fa-eye-slash');
      icon.classList.add('fa-eye');
    }
  }
</script>

<?php
$page_content = ob_get_clean();
require_once __DIR__ . '/../includes/header.php';