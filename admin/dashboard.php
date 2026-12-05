<?php
require_once "../includes/auth.php";
require_once "../config.php";
require_role('admin');

$page_title = "Dashboard";
$page_subtitle = "Overview of your construction operations";

// Stats
$sites_result = mysqli_query($conn, "SELECT * FROM sites");
$sites = $sites_result ? mysqli_num_rows($sites_result) : 0;

$workers_result = mysqli_query($conn, "SELECT * FROM workers");
$workers = $workers_result ? mysqli_num_rows($workers_result) : 0;

$today = date('Y-m-d');
$reports_result = mysqli_query($conn, "SELECT * FROM daily_reports WHERE report_date='$today'");
$reports_today = $reports_result ? mysqli_num_rows($reports_result) : 0;

// Recent activity
$recent_reports = mysqli_query($conn, "SELECT dr.*, s.site_name FROM daily_reports dr JOIN sites s ON dr.site_id = s.id ORDER BY dr.report_date DESC LIMIT 5");

$ob_content = '';
ob_start();
?>

<!-- Stats Grid -->
<div class="stats-grid">
  <div class="stat-card fade-in">
    <div class="stat-icon">📍</div>
    <div class="stat-value"><?= $sites ?></div>
    <div class="stat-label">Active Sites</div>
  </div>
  <div class="stat-card fade-in" style="animation-delay: 0.1s;">
    <div class="stat-icon">👷</div>
    <div class="stat-value"><?= $workers ?></div>
    <div class="stat-label">Workers</div>
  </div>
  <div class="stat-card fade-in" style="animation-delay: 0.2s;">
    <div class="stat-icon">📋</div>
    <div class="stat-value"><?= $reports_today ?></div>
    <div class="stat-label">Reports Today</div>
  </div>
  <div class="stat-card fade-in" style="animation-delay: 0.3s;">
    <div class="stat-icon">🏗️</div>
    <div class="stat-value"><?= $sites ?></div>
    <div class="stat-label">Total Projects</div>
  </div>
</div>

<div class="section-header">
  <div>
    <h2 class="section-title">Quick Actions</h2>
    <p class="section-subtitle">Manage your construction operations from one place</p>
  </div>
  <a href="add_site.php" class="btn btn-primary">Add New Site <i class="fas fa-plus"></i></a>
</div>

<div class="row" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem;">
  <a href="add_worker.php" class="card fade-in" style="animation-delay: 0.1s; text-decoration:none; color:inherit; display:block;">
    <div class="card-header">
      <div style="font-size:2rem; margin-bottom:0.5rem;">👷</div>
      <h3 class="card-title">Add Worker</h3>
    </div>
    <p style="color:var(--text-muted); font-size:0.9375rem; margin-bottom:1rem;">Register a new worker with name, phone, email, and password.</p>
    <div style="margin-top:auto;">
      <span class="btn btn-outline btn-sm">View Details <i class="fas fa-arrow-right"></i></span>
    </div>
  </a>

  <a href="add_site.php" class="card fade-in" style="animation-delay: 0.2s; text-decoration:none; color:inherit; display:block;">
    <div class="card-header">
      <div style="font-size:2rem; margin-bottom:0.5rem;">📍</div>
      <h3 class="card-title">Manage Sites</h3>
    </div>
    <p style="color:var(--text-muted); font-size:0.9375rem; margin-bottom:1rem;">Add, edit, and track construction site status (Active, Halt, Completed).</p>
    <div style="margin-top:auto;">
      <span class="btn btn-outline btn-sm">View Details <i class="fas fa-arrow-right"></i></span>
    </div>
  </a>

  <a href="add_report.php" class="card fade-in" style="animation-delay: 0.3s; text-decoration:none; color:inherit; display:block;">
    <div class="card-header">
      <div style="font-size:2rem; margin-bottom:0.5rem;">📋</div>
      <h3 class="card-title">Daily Reports</h3>
    </div>
    <p style="color:var(--text-muted); font-size:0.9375rem; margin-bottom:1rem;">Submit and view daily progress reports by site.</p>
    <div style="margin-top:auto;">
      <span class="btn btn-outline btn-sm">View Details <i class="fas fa-arrow-right"></i></span>
    </div>
  </a>

  <a href="view_workers.php" class="card fade-in" style="animation-delay: 0.4s; text-decoration:none; color:inherit; display:block;">
    <div class="card-header">
      <div style="font-size:2rem; margin-bottom:0.5rem;">📋</div>
      <h3 class="card-title">Assign Work</h3>
    </div>
    <p style="color:var(--text-muted); font-size:0.9375rem; margin-bottom:1rem;">Assign tasks to workers and track completion status.</p>
    <div style="margin-top:auto;">
      <span class="btn btn-outline btn-sm">View Details <i class="fas fa-arrow-right"></i></span>
    </div>
  </a>
</div>

<div class="section">
  <div class="section-header">
    <h2 class="section-title">Recent Activity</h2>
    <a href="add_report.php" class="btn btn-secondary btn-sm">View All Reports</a>
  </div>

  <?php if ($recent_reports && mysqli_num_rows($recent_reports) > 0): ?>
  <div class="table-wrapper">
    <table>
      <thead>
        <tr>
          <th>Site</th>
          <th>Date</th>
          <th>Work Done</th>
          <th>Workers</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($recent_reports)): ?>
        <tr>
          <td><?= htmlspecialchars($row['site_name']) ?></td>
          <td><?= htmlspecialchars($row['report_date']) ?></td>
          <td><?= htmlspecialchars(substr($row['work_done'], 0, 50)) . (strlen($row['work_done']) > 50 ? '...' : '') ?></td>
          <td><?= (int)$row['workers_count'] ?></td>
          <td><span class="badge badge-success">Submitted</span></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
  <?php else: ?>
  <div class="empty-state">
    <div class="empty-icon">📋</div>
    <div class="empty-title">No Recent Reports</div>
    <div class="empty-subtitle">Daily progress reports will appear here once work begins on your sites.</div>
    <a href="add_report.php" class="btn btn-primary mt-3">Submit First Report</a>
  </div>
  <?php endif; ?>
</div>

<?php
$page_content = ob_get_clean();
require_once __DIR__ . '/../includes/header.php';