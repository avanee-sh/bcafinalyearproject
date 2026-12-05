<?php
session_start();
require_once "config.php";
require_once "includes/auth.php";

$page_title = "Sign In";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // CSRF verification
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = "Invalid request. Please try again.";
    }

    if (empty($error)) {
        // ADMIN LOGIN
        if ($role === 'admin') {
            $stmt = $conn->prepare("SELECT * FROM admin WHERE email=?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($row = $result->fetch_assoc()) {
                if ($password === $row['password']) {
                    $_SESSION['user_id'] = $row['id'];
                    $_SESSION['role'] = 'admin';
                    $_SESSION['name'] = $row['name'] ?? 'Administrator';
                    header("Location: admin/dashboard.php");
                    exit;
                } else {
                    $error = "Invalid admin credentials.";
                }
            } else {
                $error = "Admin account not found.";
            }
            $stmt->close();
        }
        // WORKER LOGIN
        elseif ($role === 'worker') {
            $stmt = $conn->prepare("SELECT * FROM workers WHERE email=?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($row = $result->fetch_assoc()) {
                if (password_verify($password, $row['password'])) {
                    $_SESSION['user_id'] = $row['id'];
                    $_SESSION['role'] = 'worker';
                    $_SESSION['name'] = $row['name'] ?? 'Worker';
                    header("Location: worker/dashboard.php");
                    exit;
                } else {
                    $error = "Invalid worker credentials.";
                }
            } else {
                $error = "Worker account not found.";
            }
            $stmt->close();
        }
        // CLIENT LOGIN (site name, no password)
        elseif ($role === 'client') {
            $site_name = $email;
            $stmt = $conn->prepare("SELECT * FROM sites WHERE site_name=?");
            $stmt->bind_param("s", $site_name);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($row = $result->fetch_assoc()) {
                $_SESSION['site_id'] = $row['id'];
                $_SESSION['site_name'] = $row['site_name'];
                $_SESSION['role'] = 'client';
                $_SESSION['name'] = $row['site_name'];
                header("Location: client/dashboard.php");
                exit;
            } else {
                $error = "Site not found.";
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign In — Chief Builders & Planners</title>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    .login-hero {
      background: linear-gradient(135deg, var(--slate-900) 0%, var(--slate-800) 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem;
      position: relative;
      overflow: hidden;
    }
    .login-hero::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle, rgba(224,123,10,0.1) 0%, transparent 70%);
      animation: pulse 8s infinite alternate;
    }
    @keyframes pulse {
      0% { transform: scale(1); opacity: 0.5; }
      100% { transform: scale(1.2); opacity: 0.8; }
    }
    .login-card {
      background: var(--bg-card);
      border: 1px solid var(--slate-200);
      border-radius: var(--radius-xl);
      padding: 3rem;
      width: 100%;
      max-width: 420px;
      box-shadow: var(--shadow-xl);
      position: relative;
      z-index: 10;
      animation: fadeIn 0.5s ease both;
    }
    .login-brand {
      text-align: center;
      margin-bottom: 2rem;
    }
    .login-brand .brand-mark {
      width: 48px;
      height: 48px;
      background: linear-gradient(135deg, var(--primary), var(--primary-light));
      border-radius: var(--radius-lg);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      margin-bottom: 1rem;
    }
    .login-brand h1 {
      font-family: var(--font-display);
      font-size: 2rem;
      color: var(--text-main);
      letter-spacing: -0.02em;
    }
    .login-brand p {
      color: var(--text-muted);
      font-size: 0.875rem;
      margin-top: 0.5rem;
    }
    .role-selector {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 0.75rem;
      margin-bottom: 1.5rem;
    }
    .role-btn {
      padding: 0.875rem;
      border: 2px solid var(--slate-200);
      border-radius: var(--radius-md);
      background: var(--slate-50);
      color: var(--slate-600);
      font-size: 0.875rem;
      font-weight: 600;
      cursor: pointer;
      transition: var(--transition);
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 0.375rem;
    }
    .role-btn:hover {
      border-color: var(--primary);
      color: var(--primary);
      background: rgba(224,123,10,0.05);
    }
    .role-btn.active {
      border-color: var(--primary);
      background: rgba(224,123,10,0.1);
      color: var(--primary);
    }
    .role-btn i {
      font-size: 1.25rem;
      margin-bottom: 0.125rem;
    }
    .client-hint {
      background: #fffbeb;
      border: 1px solid #fde68a;
      border-radius: var(--radius-md);
      padding: 1rem;
      margin-bottom: 1.5rem;
      font-size: 0.875rem;
      color: #92400e;
      display: none;
    }
    .client-hint.show { display: block; }
    .client-hint i { color: var(--warning); margin-right: 0.5rem; }
    .form-group { margin-bottom: 1.25rem; }
    .form-label {
      display: block;
      font-size: 0.875rem;
      font-weight: 600;
      color: var(--slate-700);
      margin-bottom: 0.5rem;
    }
    .form-control {
      width: 100%;
      padding: 0.875rem 1rem;
      font-size: 0.9375rem;
      color: var(--text-main);
      background: var(--bg-card);
      border: 1px solid var(--slate-300);
      border-radius: var(--radius-md);
      transition: var(--transition);
      font-family: var(--font-sans);
    }
    .form-control:focus {
      outline: none;
      border-color: var(--primary);
      box-shadow: 0 0 0 3px var(--primary-glow);
    }
    .password-wrapper {
      position: relative;
    }
    .toggle-password {
      position: absolute;
      right: 1rem;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: var(--slate-400);
      cursor: pointer;
      font-size: 1rem;
    }
    .btn-login {
      width: 100%;
      padding: 0.875rem;
      background: var(--primary);
      color: var(--text-invert);
      border: none;
      border-radius: var(--radius-md);
      font-size: 1rem;
      font-weight: 600;
      font-family: var(--font-sans);
      cursor: pointer;
      transition: var(--transition);
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
    }
    .btn-login:hover {
      background: var(--primary-dark);
      transform: translateY(-1px);
      box-shadow: var(--shadow-md);
    }
    .btn-login:active {
      transform: translateY(0);
    }
    .divider {
      display: flex;
      align-items: center;
      gap: 1rem;
      margin: 1.5rem 0;
      color: var(--slate-400);
      font-size: 0.75rem;
      text-transform: uppercase;
      letter-spacing: 0.1em;
    }
    .divider-line { flex: 1; height: 1px; background: var(--slate-200); }
    .footer-links {
      display: flex;
      justify-content: space-between;
      font-size: 0.875rem;
      color: var(--text-muted);
      margin-top: 1.5rem;
    }
    .footer-links a {
      color: var(--primary);
      text-decoration: none;
      font-weight: 500;
    }
    .footer-links a:hover { text-decoration: underline; }
    .alert {
      padding: 1rem 1.25rem;
      border-radius: var(--radius-md);
      font-size: 0.875rem;
      margin-bottom: 1.5rem;
      border: 1px solid;
      display: flex;
      align-items: center;
      gap: 0.75rem;
      background: #fef2f2;
      border-color: #fecaca;
      color: #b91c1c;
    }
    .alert i { color: #ef4444; }
    .demo-credentials {
      margin-top: 2rem;
      padding: 1rem;
      background: var(--slate-50);
      border-radius: var(--radius-md);
      font-size: 0.8125rem;
      color: var(--slate-600);
    }
    .demo-credentials h4 {
      color: var(--slate-800);
      margin-bottom: 0.5rem;
      font-size: 0.875rem;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }
    .demo-credentials kbd {
      background: var(--slate-800);
      color: var(--text-invert);
      padding: 0.125rem 0.375rem;
      border-radius: var(--radius-sm);
      font-size: 0.75rem;
      font-family: var(--font-sans);
    }
  </style>
</head>
<body>

<div class="login-hero">
  <div class="login-card">
    <div class="login-brand">
      <div class="brand-mark">🏗️</div>
      <h1>Chief Builders<br>&amp; Planners</h1>
      <p>Construction Management Portal</p>
    </div>

    <?php if ($error): ?>
    <div class="alert">
      <i class="fas fa-exclamation-circle"></i>
      <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="" id="loginForm">
      <?= csrf_field() ?>

      <input type="hidden" name="role" id="roleField" value="admin">

      <div class="role-selector">
        <button type="button" class="role-btn active" data-role="admin" onclick="selectRole('admin', this)">
          <i class="fas fa-user-shield"></i>
          <span>Admin</span>
        </button>
        <button type="button" class="role-btn" data-role="worker" onclick="selectRole('worker', this)">
          <i class="fas fa-user-hard-hat"></i>
          <span>Worker</span>
        </button>
        <button type="button" class="role-btn" data-role="client" onclick="selectRole('client', this)">
          <i class="fas fa-user-tie"></i>
          <span>Client</span>
        </button>
      </div>

      <div class="client-hint show" id="clientHint">
        <i class="fas fa-info-circle"></i>
        <strong>Client Access:</strong> Enter your site name. No password required.
      </div>

      <div class="form-group" id="emailGroup">
        <label class="form-label" id="emailLabel">Email Address</label>
        <input type="email" name="email" id="emailInput" class="form-control"
               placeholder="admin@cbp.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
      </div>

      <div class="form-group password-wrapper" id="passwordGroup">
        <label class="form-label">Password</label>
        <input type="password" name="password" id="passwordInput" class="form-control"
               placeholder="••••••••" required autocomplete="current-password">
        <button type="button" class="toggle-password" onclick="togglePassword()">
          <i class="fas fa-eye" id="toggleIcon"></i>
        </button>
      </div>

      <button type="submit" class="btn-login" id="loginBtn">
        <i class="fas fa-sign-in-alt"></i> Sign In
      </button>
    </form>

    <div class="divider">
      <div class="divider-line"></div>
      <span>Or continue as</span>
      <div class="divider-line"></div>
    </div>

    <div class="footer-links">
      <a href="#">Forgot password?</a>
      <a href="#">Contact support</a>
    </div>

    <div class="demo-credentials">
      <h4>Demo Credentials</h4>
      <p><strong>Admin:</strong> <kbd>admin</kbd> / <kbd>admin</kbd></p>
      <p><strong>Client:</strong> Enter any site name (no password)</p>
    </div>
  </div>
</div>

<script>
  let currentRole = 'admin';
  const roleBtns = document.querySelectorAll('.role-btn');
  const roleField = document.getElementById('roleField');
  const emailLabel = document.getElementById('emailLabel');
  const emailInput = document.getElementById('emailInput');
  const passwordGroup = document.getElementById('passwordGroup');
  const clientHint = document.getElementById('clientHint');
  const loginBtn = document.getElementById('loginBtn');

  function selectRole(role, btn) {
    currentRole = role;
    roleField.value = role;

    roleBtns.forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    if (role === 'client') {
      emailLabel.textContent = 'Site Name';
      emailInput.placeholder = 'e.g. krishnamritham';
      emailInput.type = 'text';
      passwordGroup.style.display = 'none';
      clientHint.classList.add('show');
      loginBtn.innerHTML = '<i class="fas fa-search"></i> View Project';
    } else {
      emailLabel.textContent = 'Email Address';
      emailInput.placeholder = role === 'admin' ? 'admin@cbp.com' : 'worker@cbp.com';
      emailInput.type = 'email';
      passwordGroup.style.display = 'block';
      clientHint.classList.remove('show');
      loginBtn.innerHTML = '<i class="fas fa-sign-in-alt"></i> Sign In';
    }
  }

  function togglePassword() {
    const pass = document.getElementById('passwordInput');
    const icon = document.getElementById('toggleIcon');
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

</body>
</html>