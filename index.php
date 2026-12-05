<?php
session_start();
include("config.php");

if (!$conn) {
    die("Database connection failed");
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $role = $_POST['role'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // ================= ADMIN LOGIN =================
    if ($role === 'admin') {

        $stmt = $conn->prepare("SELECT * FROM admin WHERE email=?");
        if (!$stmt) {
            die("Admin Query Error: " . $conn->error);
        }

        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();

            // If using plain password
            if ($password === $row['password']) {

                $_SESSION['user_id'] = $row['id'];
                $_SESSION['role'] = 'admin';
                $_SESSION['name'] = $row['name'] ?? 'Admin';

                header("Location: admin/dashboard.php");
                exit;

            } else {
                $error = "Invalid password.";
            }

        } else {
            $error = "Admin not found.";
        }

        $stmt->close();
    }

    // ================= WORKER LOGIN =================
    elseif ($role === 'worker') {

        $stmt = $conn->prepare("SELECT * FROM workers WHERE email=?");
        if (!$stmt) {
            die("Worker Query Error: " . $conn->error);
        }

        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();

            if ($password === $row['password']) {

                $_SESSION['user_id'] = $row['id'];
                $_SESSION['role'] = 'worker';
                $_SESSION['name'] = $row['name'] ?? 'Worker';

                header("Location: worker/dashboard.php");
                exit;

            } else {
                $error = "Invalid password.";
            }

        } else {
            $error = "Worker not found.";
        }

        $stmt->close();
    }

    // ================= CLIENT LOGIN =================
    elseif ($role === 'client') {

        $site_name = trim($email);

        $stmt = $conn->prepare("SELECT * FROM sites WHERE site_name=?");
        if (!$stmt) {
            die("Client Query Error: " . $conn->error);
        }

        $stmt->bind_param("s", $site_name);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();

            $_SESSION['site_id'] = $row['id'];
            $_SESSION['site_name'] = $row['site_name'];
            $_SESSION['role'] = 'client';

            header("Location: client/dashboard.php");
            exit;

        } else {
            $error = "Site not found.";
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Chief Builders & Planners — Login</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root {
  --amber:      #f5a623;
  --amber-deep: #e07b0a;
  --amber-dark: #c45e00;
  --dark:       #0e0b06;
  --dark2:      #1a1208;
  --dark3:      #231910;
  --panel:      #1e1610;
  --card:       #261c10;
  --border:     #3d2f20;
  --text:       #f0e4d0;
  --muted:      #8a7a68;
  --faint:      #5a4535;
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; }

body {
  font-family: 'Barlow', sans-serif;
  background: var(--dark2);
  color: var(--text);
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
}

.page {
  width: 860px;
  min-height: 560px;
  display: flex;
  border-radius: 16px;
  overflow: hidden;
  box-shadow: 0 32px 80px rgba(0,0,0,0.7);
}

/* ── LEFT PANEL ── */
.left-panel {
  width: 52%;
  background: linear-gradient(160deg, #f5a623 0%, #e07b0a 50%, #c45e00 100%);
  display: flex;
  flex-direction: column;
  justify-content: flex-end;
  padding: 40px;
  position: relative;
  overflow: hidden;
}
.bp-pattern {
  position: absolute; inset: 0; opacity: 0.07;
  background-image:
    repeating-linear-gradient(0deg, #000 0, #000 1px, transparent 0, transparent 50%),
    repeating-linear-gradient(90deg, #000 0, #000 1px, transparent 0, transparent 50%);
  background-size: 40px 40px;
}
.hard-hat { position: absolute; top: 28px; right: 32px; font-size: 48px; }
.beam  { position: absolute; bottom: 160px; left: 0; right: 0;   height: 6px; background: rgba(0,0,0,0.18); }
.beam2 { position: absolute; bottom: 100px; left: 0; right: 40%; height: 4px; background: rgba(0,0,0,0.12); }
.crane-arm { position: absolute; top: 0; right: 60px; width: 4px; height: 45%; background: rgba(0,0,0,0.2); }
.crane-h   { position: absolute; top: 0; right: 60px; height: 4px; width: 55%; background: rgba(0,0,0,0.2); }
.logo-wrap { position: relative; z-index: 2; }
.brand { font-family: 'Bebas Neue', sans-serif; font-size: 52px; color: #1a0f00; line-height: 1; letter-spacing: 1px; }
.brand span { color: #fff; }
.tagline { font-size: 13px; font-weight: 500; color: rgba(255,255,255,0.75); letter-spacing: 3px; text-transform: uppercase; margin-top: 8px; }
.badges { display: flex; gap: 10px; margin-top: 24px; flex-wrap: wrap; }
.badge {
  background: rgba(0,0,0,0.2); border: 1px solid rgba(255,255,255,0.25);
  border-radius: 4px; padding: 5px 12px; font-size: 11px; color: #fff;
  font-weight: 600; letter-spacing: 1.5px; text-transform: uppercase;
}

/* ── RIGHT PANEL ── */
.right-panel {
  flex: 1;
  display: flex;
  flex-direction: column;
  justify-content: center;
  padding: 48px 44px;
  background: var(--panel);
  position: relative;
}
.tape {
  position: absolute; top: 0; left: 0; right: 0; height: 5px;
  background: repeating-linear-gradient(90deg, var(--amber) 0, var(--amber) 24px, var(--dark2) 24px, var(--dark2) 32px);
}

.login-title { font-family: 'Bebas Neue', sans-serif; font-size: 34px; color: var(--amber); letter-spacing: 2px; margin-bottom: 4px; }
.login-sub   { font-size: 13px; color: var(--muted); margin-bottom: 32px; font-weight: 500; }

/* Error */
.error-box {
  display: flex; align-items: center; gap: 10px;
  background: rgba(200,50,50,0.1); border: 1px solid rgba(200,50,50,0.3);
  border-radius: 7px; padding: 12px 16px;
  font-size: 13px; color: #f07070; margin-bottom: 20px;
}

/* Fields */
.field-label { font-size: 11px; font-weight: 600; color: #a08060; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 6px; display: block; }
.field-wrap { margin-bottom: 20px; position: relative; }

.field-wrap input,
.field-wrap select {
  width: 100%; background: #2a1f14; border: 1.5px solid var(--border);
  border-radius: 6px; padding: 12px 16px; font-size: 14px; color: var(--text);
  font-family: 'Barlow', sans-serif; outline: none;
  appearance: none; -webkit-appearance: none; transition: border-color 0.2s;
}
.field-wrap input::placeholder { color: #6a5040; }
.field-wrap input:focus,
.field-wrap select:focus { border-color: var(--amber); }
.field-wrap select { cursor: pointer; }

/* Client hint box */
.client-hint {
  display: none;
  background: rgba(245,166,35,0.08);
  border: 1px solid rgba(245,166,35,0.2);
  border-radius: 7px;
  padding: 12px 16px;
  font-size: 13px;
  color: var(--muted);
  margin-bottom: 20px;
  line-height: 1.6;
}
.client-hint strong { color: var(--amber); }
.client-hint.show { display: block; }

/* Password field wrapper for animation */
#password-wrap {
  transition: all 0.3s ease;
  overflow: hidden;
  max-height: 80px;
  opacity: 1;
}
#password-wrap.hidden {
  max-height: 0;
  opacity: 0;
  margin: 0;
  padding: 0;
  pointer-events: none;
}

/* Divider */
.divider { display: flex; align-items: center; gap: 12px; margin: 4px 0 20px; }
.divider-line { flex: 1; height: 1px; background: var(--border); }
.divider span { font-size: 11px; color: var(--faint); font-weight: 600; letter-spacing: 1px; text-transform: uppercase; }

/* Button */
.btn-login {
  width: 100%; padding: 14px;
  background: linear-gradient(135deg, var(--amber), var(--amber-deep));
  border: none; border-radius: 6px;
  font-family: 'Bebas Neue', sans-serif; font-size: 22px;
  letter-spacing: 2px; color: #1a0f00;
  cursor: pointer; transition: opacity 0.2s, transform 0.1s;
  box-shadow: 0 4px 20px rgba(224,123,10,0.25);
}
.btn-login:hover { opacity: 0.92; }
.btn-login:active { transform: scale(0.98); }

.footer-note { margin-top: 20px; text-align: center; font-size: 12px; color: var(--faint); }
.footer-note a { color: var(--amber); text-decoration: none; font-weight: 600; }

/* Role icons in select */
.role-icons { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); pointer-events: none; font-size: 14px; }

@media (max-width: 700px) {
  .page { width: 100%; min-height: 100vh; border-radius: 0; flex-direction: column; }
  .left-panel { width: 100%; min-height: 200px; padding: 28px; }
  .brand { font-size: 36px; }
  .right-panel { padding: 32px 24px; }
}
</style>
</head>
<body>

<div class="page">

  <!-- LEFT -->
  <div class="left-panel">
    <div class="bp-pattern"></div>
    <div class="crane-arm"></div>
    <div class="crane-h"></div>
    <div class="beam"></div>
    <div class="beam2"></div>
    <div class="hard-hat">⛑️</div>
    <div class="logo-wrap">
      <div class="brand">CHIEF<br><span>BUILDERS</span><br>& PLANNERS</div>
      <div class="tagline">Built on trust. Raised with precision.</div>
      <div class="badges">
        <div class="badge">Est. 2004</div>
        <div class="badge">ISO Certified</div>
        <div class="badge">Licensed</div>
      </div>
    </div>
  </div>

  <!-- RIGHT -->
  <div class="right-panel">
    <div class="tape"></div>
    <div class="login-title">Portal Access</div>
    <div class="login-sub" id="login-sub">Sign in to your workspace</div>

    <?php if ($error): ?>
    <div class="error-box">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">

      <!-- Role -->
      <div class="field-wrap">
        <label class="field-label">Access Level</label>
        <select name="role" id="role-select" onchange="handleRoleChange(this.value)">
          <option value="admin"  <?= ($_POST['role']??'admin')  ==='admin'  ? 'selected':'' ?>>🔑  Admin — Full Access</option>
          <option value="worker" <?= ($_POST['role']??'')       ==='worker' ? 'selected':'' ?>>🦺  Worker — Site Access</option>
          <option value="client" <?= ($_POST['role']??'')       ==='client' ? 'selected':'' ?>>👤  Client — Project View</option>
        </select>
      </div>

      <!-- Client hint -->
      <div class="client-hint <?= ($_POST['role']??'')==='client' ? 'show':'' ?>" id="client-hint">
        <strong>Client Access:</strong> No password needed.<br>
        Just enter your <strong>site name</strong> below to view your project.
      </div>

      <!-- Email / Site Name -->
      <div class="field-wrap">
        <label class="field-label" id="email-label">Email Address</label>
        <input
          id="email-input"
          name="email"
          type="text"
          placeholder="you@chiefbuilders.com"
          value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
          required
          autocomplete="off"
        >
      </div>

      <!-- Password (hidden for client) -->
      <div class="field-wrap <?= ($_POST['role']??'')==='client' ? 'hidden':'' ?>" id="password-wrap">
        <label class="field-label">Password</label>
        <input
          id="password-input"
          name="password"
          type="password"
          placeholder="••••••••"
          autocomplete="current-password"
        >
      </div>

      <div class="divider">
        <div class="divider-line"></div>
        <span id="divider-text">secure login</span>
        <div class="divider-line"></div>
      </div>

      <button class="btn-login" type="submit" id="login-btn">Enter Site</button>

      <div class="footer-note">
        Trouble signing in? <a href="#">Contact your supervisor</a>
      </div>

    </form>
  </div>
</div>

<script>
function handleRoleChange(role) {
  const passwordWrap  = document.getElementById('password-wrap');
  const clientHint    = document.getElementById('client-hint');
  const emailLabel    = document.getElementById('email-label');
  const emailInput    = document.getElementById('email-input');
  const loginSub      = document.getElementById('login-sub');
  const dividerText   = document.getElementById('divider-text');
  const loginBtn      = document.getElementById('login-btn');
  const passwordInput = document.getElementById('password-input');

  if (role === 'client') {
    // Hide password
    passwordWrap.classList.add('hidden');
    passwordInput.removeAttribute('required');

    // Show hint
    clientHint.classList.add('show');

    // Update labels
    emailLabel.textContent   = 'Site Name';
    emailInput.placeholder   = 'e.g. krishnamritham';
    emailInput.type          = 'text';
    loginSub.textContent     = 'Enter your site name to view your project';
    dividerText.textContent  = 'view project';
    loginBtn.textContent     = 'View My Project';

  } else {
    // Show password
    passwordWrap.classList.remove('hidden');
    passwordInput.setAttribute('required', 'required');

    // Hide hint
    clientHint.classList.remove('show');

    // Restore labels
    emailLabel.textContent   = 'Email Address';
    emailInput.placeholder   = 'you@chiefbuilders.com';
    emailInput.type          = 'email';
    loginSub.textContent     = 'Sign in to your workspace';
    dividerText.textContent  = 'secure login';
    loginBtn.textContent     = 'Enter Site';
  }
}

// Run on page load if client was previously selected (after error)
window.addEventListener('DOMContentLoaded', function() {
  const role = document.getElementById('role-select').value;
  if (role) handleRoleChange(role);
});
</script>

</body>
</html>