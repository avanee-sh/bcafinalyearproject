<?php
session_start();
require_once "../config.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'worker') {
    header("Location: ../index.php");
    exit;
}

$page_title = "My Tasks";
$page_subtitle = "View and manage your assigned work";

$worker_id = (int)$_SESSION['user_id'];
$name = $_SESSION['name'] ?? 'Worker';

// Mark task completed
if (isset($_GET['complete'])) {
    $tid = (int)$_GET['complete'];
    $stmt = $conn->prepare("UPDATE work_assignments SET status='completed' WHERE id=? AND worker_id=?");
    $stmt->bind_param("ii", $tid, $worker_id);
    $stmt->execute();
    $stmt->close();
    header("Location: dashboard.php");
    exit;
}

// Fetch worker details
$w = $conn->prepare("SELECT * FROM workers WHERE id=?");
$w->bind_param("i", $worker_id);
$w->execute();
$worker = $w->get_result()->fetch_assoc();
$w->close();

// Fetch tasks
$tasks = $conn->prepare("SELECT wa.*, s.site_name FROM work_assignments wa LEFT JOIN sites s ON wa.site_id = s.id WHERE wa.worker_id = ? ORDER BY wa.id DESC");
$tasks->bind_param("i", $worker_id);
$tasks->execute();
$rows = $tasks->get_result();

// Counts
$pending = 0;
$completed = 0;
if ($rows) {
    while ($t = $rows->fetch_assoc()) {
        if ($t['status'] === 'completed') $completed++;
        else $pending++;
    }
    // Reset pointer
    $tasks->bind_param("i", $worker_id);
    $tasks->execute();
    $rows = $tasks->get_result();
}

ob_start();
?>

<!-- Welcome Hero -->
<div class="section" style="background:linear-gradient(135deg, var(--slate-800) 0%, var(--slate-900) 100%); color:var(--text-invert); border:none; margin-bottom:2rem;">
  <div style="display:flex; align-items:center; justify-content:space-between;">
    <div>
      <div style="font-size:0.875rem; color:var(--slate-300); text-transform:uppercase; letter-spacing:0.1em; margin-bottom:0.5rem;">Hello, <?= htmlspecialchars($name) ?></div>
      <h1 style="font-family:var(--font-display); font-size:2rem; margin-bottom:0.5rem;">Your Tasks</h1>
      <p style="opacity:0.9; font-size:0.9375rem;">Manage your assigned work and mark tasks as complete.</p>
    </div>
    <div class="user-avatar" style="width:56px; height:56px; font-size:1.5rem;">
      <?= strtoupper(substr($name, 0, 1)) ?>
    </div>
  </div>
</div>

<!-- Stats -->
<div class="stats-grid">
  <div class="stat-card fade-in">
    <div class="stat-icon">⏳</div>
    <div class="stat-value"><?= $pending ?></div>
    <div class="stat-label">Pending Tasks</div>
  </div>
  <div class="stat-card fade-in" style="animation-delay: 0.1s;">
    <div class="stat-icon">✅</div>
    <div class="stat-value"><?= $completed ?></div>
    <div class="stat-label">Completed Tasks</div>
  </div>
  <div class="stat-card fade-in" style="animation-delay: 0.2s;">
    <div class="stat-icon">📊</div>
    <div class="stat-value"><?= $pending + $completed ?></div>
    <div class="stat-label">Total Tasks</div>
  </div>
</div>

<div class="section">
  <div class="section-header">
    <h2 class="section-title">Assigned Tasks</h2>
    <p class="section-subtitle">Tasks assigned to you by the administrator</p>
  </div>

  <?php
  $has = false;
  if ($rows):
  while ($t = $rows->fetch_assoc()):
      $has = true;
      $done = ($t['status'] === 'completed');
  ?>
  <div class="card fade-in" style="border-left:4px solid <?= $done ? 'var(--success)' : 'var(--primary)' ?>; <?= $done ? 'opacity:0.8;' : '' ?> animation-delay:0.1s;">
    <div style="display:flex; align-items:flex-start; gap:1rem;">
      <div style="width:40px; height:40px; background:<?= $done ? 'var(--success)' : 'var(--primary-light)' ?>; color:<?= $done ? 'var(--text-invert)' : 'var(--primary-dark)' ?>; border-radius:var(--radius-md); display:flex; align-items:center; justify-content:center; font-size:1.25rem; flex-shrink:0;">
        <?= $done ? '✅' : '📋' ?>
      </div>
      <div>
        <div style="font-weight:600; color:var(--text-main); font-size:1rem;"><?= htmlspecialchars($t['task'] ?? 'No Task') ?></div>
        <div style="color:var(--text-muted); font-size:0.875rem; margin-top:0.25rem;">
          <span style="font-weight:600;">Site:</span> <?= htmlspecialchars($t['site_name'] ?? '—') ?>
        </div>
        <?php if (isset($t['due_date']) && $t['due_date']): ?>
        <div style="color:var(--text-muted); font-size:0.875rem; margin-top:0.125rem;">
          <span style="font-weight:600;">Due:</span> <?= htmlspecialchars($t['due_date']) ?>
        </div>
        <?php endif; ?>
        <div style="color:var(--text-muted); font-size:0.875rem; margin-top:0.25rem;">
          <span style="font-weight:600;">Status:</span>
          <span class="badge <?= $done ? 'badge-success' : 'badge-warning' ?>">
            <?= ucfirst($t['status'] ?? 'pending') ?>
          </span>
        </div>
      </div>
      <?php if (!$done): ?>
      <div style="margin-left:auto;">
        <a href="?complete=<?= (int)$t['id'] ?>" class="btn btn-success btn-sm" onclick="return confirm('Mark this task as completed?')">
          <i class="fas fa-check"></i> Mark Done
        </a>
      </div>
      <?php endif; ?>
    </div>
  </div>
  <?php endwhile; endif; ?>

  <?php if (!$has): ?>
  <div class="empty-state">
    <div class="empty-icon">📭</div>
    <div class="empty-title">No Tasks Yet</div>
    <div class="empty-subtitle">The administrator has not assigned any work to you yet.</div>
  </div>
  <?php endif; ?>
</div>

<?php
$page_content = ob_get_clean();
require_once __DIR__ . '/../includes/header.php';