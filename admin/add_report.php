<?php
require_once "../includes/auth.php";
require_once "../config.php";
require_role('admin');

$page_title = "Daily Reports";
$page_subtitle = "Submit and track daily progress reports by site";

if (isset($_POST['save'])) {
    verify_csrf($_POST['csrf_token'] ?? '');
    $site_id = (int)($_POST['site_id'] ?? 0);
    $date = $_POST['date'] ?? '';
    $work = trim($_POST['work_done'] ?? '');
    $workers = (int)($_POST['workers'] ?? 0);

    if ($site_id === 0 || $date === '' || $work === '' || $workers === 0) {
        $error = "All fields are required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO daily_reports (site_id, report_date, work_done, workers_count) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("issi", $site_id, $date, $work, $workers);
        if ($stmt->execute()) {
            header("Location: add_report.php?success=1");
            exit;
        } else {
            $error = "Insert Error: " . htmlspecialchars($conn->error);
        }
        $stmt->close();
    }
}

$success = isset($_GET['success']);

// Fetch sites for dropdown
$sites = mysqli_query($conn, "SELECT * FROM sites ORDER BY site_name ASC");

// Filter
$filter = $_GET['filter'] ?? 'all';
$query = "SELECT dr.*, s.site_name FROM daily_reports dr JOIN sites s ON dr.site_id = s.id";
if ($filter == 'today') {
    $query .= " WHERE dr.report_date = CURDATE()";
} elseif ($filter == 'yesterday') {
    $query .= " WHERE dr.report_date = DATE_SUB(CURDATE(), INTERVAL 1 DAY)";
} elseif ($filter == 'week') {
    $query .= " WHERE YEARWEEK(dr.report_date, 1) = YEARWEEK(CURDATE(), 1)";
} elseif ($filter == 'month') {
    $query .= " WHERE MONTH(dr.report_date) = MONTH(CURDATE()) AND YEAR(dr.report_date) = YEAR(CURDATE())";
}
$query .= " ORDER BY dr.report_date DESC";
$result = mysqli_query($conn, $query);

ob_start();
?>

<!-- Stats -->
<div class="stats-grid">
  <div class="stat-card fade-in">
    <div class="stat-icon">📋</div>
    <div class="stat-value"><?= $result ? mysqli_num_rows($result) : 0 ?></div>
    <div class="stat-label">Total Reports</div>
  </div>
  <div class="stat-card fade-in" style="animation-delay: 0.1s;">
    <div class="stat-icon">📅</div>
    <div class="stat-value"><?= date('d M') ?></div>
    <div class="stat-label">Today's Date</div>
  </div>
</div>

<?php if (isset($error)): ?>
<div class="alert alert-error">
  <i class="fas fa-exclamation-circle"></i>
  <?= htmlspecialchars($error) ?>
</div>
<?php endif; ?>

<?php if ($success): ?>
<div class="alert alert-success">
  <i class="fas fa-check-circle"></i>
  Report saved successfully!
</div>
<?php endif; ?>

<div class="row" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(420px, 1fr)); gap: 2rem;">

  <!-- Submit Report Form -->
  <div class="section">
    <div class="section-header">
      <h2 class="section-title">Submit Daily Report</h2>
    </div>
    <form method="POST">
      <?= csrf_field() ?>

      <div class="form-group">
        <label class="form-label">Select Site</label>
        <select name="site_id" class="form-select form-control" required>
          <option value="">— Choose a site —</option>
          <?php while ($r = mysqli_fetch_assoc($sites)): ?>
          <option value="<?= (int)$r['id'] ?>"><?= htmlspecialchars($r['site_name']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="form-group">
        <label class="form-label">Report Date</label>
        <input type="date" name="date" class="form-control" value="<?= date('Y-m-d') ?>" required>
      </div>

      <div class="form-group">
        <label class="form-label">Work Done</label>
        <textarea name="work_done" class="form-control" rows="4" placeholder="Describe the work completed today..." required></textarea>
      </div>

      <div class="form-group">
        <label class="form-label">Number of Workers</label>
        <input type="number" name="workers" class="form-control" min="1" required>
      </div>

      <button type="submit" name="save" class="btn btn-primary w-full">
        <i class="fas fa-save"></i> Submit Report
      </button>
    </form>
  </div>

  <!-- Previous Reports -->
  <div class="section">
    <div class="section-header">
      <h2 class="section-title">Previous Reports</h2>
      <div style="display:flex; gap:0.5rem; flex-wrap:wrap; margin-bottom:1rem;">
        <a href="?filter=all" class="btn btn-outline btn-sm <?= $filter === 'all' ? 'btn-primary' : '' ?>">All</a>
        <a href="?filter=today" class="btn btn-outline btn-sm <?= $filter === 'today' ? 'btn-primary' : '' ?>">Today</a>
        <a href="?filter=yesterday" class="btn btn-outline btn-sm <?= $filter === 'yesterday' ? 'btn-primary' : '' ?>">Yesterday</a>
        <a href="?filter=week" class="btn btn-outline btn-sm <?= $filter === 'week' ? 'btn-primary' : '' ?>">This Week</a>
        <a href="?filter=month" class="btn btn-outline btn-sm <?= $filter === 'month' ? 'btn-primary' : '' ?>">This Month</a>
      </div>
    </div>

    <?php if ($result && mysqli_num_rows($result) > 0): ?>
    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>Site</th>
            <th>Date</th>
            <th>Work Done</th>
            <th>Workers</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?= htmlspecialchars($row['site_name']) ?></td>
            <td><?= htmlspecialchars($row['report_date']) ?></td>
            <td><?= htmlspecialchars(substr($row['work_done'], 0, 60)) . (strlen($row['work_done']) > 60 ? '...' : '') ?></td>
            <td><?= (int)$row['workers_count'] ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
    <?php else: ?>
    <div class="empty-state">
      <div class="empty-icon">📋</div>
      <div class="empty-title">No Reports</div>
      <div class="empty-subtitle">No reports match the selected filter.</div>
    </div>
    <?php endif; ?>
  </div>

</div>

<?php
$page_content = ob_get_clean();
require_once __DIR__ . '/../includes/header.php';