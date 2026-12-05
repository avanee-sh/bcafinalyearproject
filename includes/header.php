<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config.php';

$current_page = basename($_SERVER['PHP_SELF']);
$user_role = $_SESSION['role'] ?? 'guest';
$user_name = $_SESSION['name'] ?? $_SESSION['site_name'] ?? 'User';
$user_id = $_SESSION['user_id'] ?? $_SESSION['site_id'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $page_title ?? 'Chief Builders & Planners' ?> — CBP</title>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="app-layout">

  <!-- Sidebar (Admin only) -->
  <?php if ($user_role === 'admin'): ?>
  <aside class="app-sidebar" id="appSidebar">
    <div class="sidebar-header">
      <div class="brand-mark">🏗️</div>
      <div class="brand-text">CBP</div>
    </div>

    <nav class="sidebar-nav">
      <div class="nav-item">
        <a href="dashboard.php" class="nav-link <?= $current_page === 'dashboard.php' ? 'active' : '' ?>">
          <span class="nav-icon"><i class="fas fa-tachometer-alt"></i></span>
          Dashboard
        </a>
      </div>
      <div class="nav-item">
        <a href="add_site.php" class="nav-link <?= $current_page === 'add_site.php' ? 'active' : '' ?>">
          <span class="nav-icon"><i class="fas fa-map-marker-alt"></i></span>
          Sites
        </a>
      </div>
      <div class="nav-item">
        <a href="add_worker.php" class="nav-link <?= $current_page === 'add_worker.php' ? 'active' : '' ?>">
          <span class="nav-icon"><i class="fas fa-user-hard-hat"></i></span>
          Workers
        </a>
      </div>
      <div class="nav-item">
        <a href="view_workers.php" class="nav-link <?= $current_page === 'view_workers.php' ? 'active' : '' ?>">
          <span class="nav-icon"><i class="fas fa-users"></i></span>
          Assign Work
        </a>
      </div>
      <div class="nav-item">
        <a href="add_report.php" class="nav-link <?= $current_page === 'add_report.php' ? 'active' : '' ?>">
          <span class="nav-icon"><i class="fas fa-clipboard-list"></i></span>
          Daily Reports
        </a>
      </div>
      <div class="nav-item">
        <a href="upload_image.php" class="nav-link <?= $current_page === 'upload_image.php' ? 'active' : '' ?>">
          <span class="nav-icon"><i class="fas fa-image"></i></span>
          Site Images
        </a>
      </div>
    </nav>

    <div class="sidebar-footer">
      <div class="user-mini">
        <div class="user-avatar-mini"><?= strtoupper(substr($user_name, 0, 1)) ?></div>
        <div>
          <div class="user-name"><?= htmlspecialchars($user_name) ?></div>
          <div class="user-role">Administrator</div>
        </div>
      </div>
    </div>
  </aside>
  <?php endif; ?>

  <!-- Main Content -->
  <div class="app-main">

    <!-- Top Header -->
    <header class="app-header">
      <div class="header-left">
        <?php if ($user_role === 'admin'): ?>
        <button class="menu-toggle" id="menuToggle" aria-label="Toggle sidebar">
          <i class="fas fa-bars"></i>
        </button>
        <?php endif; ?>

        <div>
          <div class="page-title"><?= $page_title ?? 'Dashboard' ?></div>
          <div class="page-subtitle"><?= $page_subtitle ?? 'Chief Builders & Planners' ?></div>
        </div>
      </div>

      <div class="header-right">
        <div class="user-profile">
          <div class="user-info">
            <div class="user-name"><?= htmlspecialchars($user_name) ?></div>
            <div class="user-role"><?= ucfirst($user_role) ?></div>
          </div>
          <div class="user-avatar"><?= strtoupper(substr($user_name, 0, 1)) ?></div>
        </div>

        <?php if ($user_role === 'admin'): ?>
        <form method="POST" action="../logout.php" style="margin:0;" onsubmit="return confirm('Are you sure you want to logout?')">
          <button type="submit" class="btn-logout">
            <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
          </button>
        </form>
        <?php else: ?>
        <a href="../logout.php" class="btn-logout" style="background:var(--slate-600);">
          <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
        </a>
        <?php endif; ?>
      </div>
    </header>

    <!-- Page Content -->
    <main class="app-content">
      <?= $page_content ?? '' ?>
    </main>

  </div>

</div>

<script>
  // Sidebar toggle for mobile
  const menuToggle = document.getElementById('menuToggle');
  const sidebar = document.getElementById('appSidebar');
  if (menuToggle && sidebar) {
    menuToggle.addEventListener('click', () => {
      sidebar.classList.toggle('collapsed');
    });
  }
</script>
</body>
</html>