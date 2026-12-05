<?php
session_start();
require_once "../config.php";

if (!isset($_SESSION['site_id']) || $_SESSION['role'] !== 'client') {
    header("Location: ../index.php");
    exit;
}

$page_title = "Project View";
$page_subtitle = "Track progress of your construction site";
$site_name = $_SESSION['site_name'] ?? 'Project';
$site_id = (int)$_SESSION['site_id'];

// Fetch reports for this site
$reports = mysqli_query($conn, "SELECT * FROM daily_reports WHERE site_id=$site_id ORDER BY report_date DESC");

// Fetch images for this site
$images = mysqli_query($conn, "SELECT * FROM site_images WHERE site_id=$site_id ORDER BY id DESC");

ob_start();
?>

<!-- Header Banner -->
<div class="section" style="background:linear-gradient(135deg, var(--slate-800) 0%, var(--slate-900) 100%); color:var(--text-invert); border:none;">
  <div style="display:flex; align-items:center; gap:1rem; margin-bottom:1rem;">
    <div class="brand-mark" style="width:40px; height:40px; font-size:1.5rem;">🏗️</div>
    <div>
      <div style="font-family:var(--font-display); font-size:1.5rem; font-weight:600;"><?= htmlspecialchars($site_name) ?></div>
      <div style="font-size:0.875rem; color:var(--slate-300);">Client Project Portal</div>
    </div>
  </div>
  <div style="opacity:0.9; font-size:0.9375rem;">
    View daily progress reports and site photos for your construction project.
  </div>
</div>

<!-- Stats -->
<div class="stats-grid">
  <div class="stat-card fade-in">
    <div class="stat-icon">📋</div>
    <div class="stat-value"><?= $reports ? mysqli_num_rows($reports) : 0 ?></div>
    <div class="stat-label">Progress Reports</div>
  </div>
  <div class="stat-card fade-in" style="animation-delay: 0.1s;">
    <div class="stat-icon">📷</div>
    <div class="stat-value"><?= $images ? mysqli_num_rows($images) : 0 ?></div>
    <div class="stat-label">Site Photos</div>
  </div>
  <div class="stat-card fade-in" style="animation-delay: 0.2s;">
    <div class="stat-icon">📅</div>
    <div class="stat-value"><?= date('M Y') ?></div>
    <div class="stat-label">Current Month</div>
  </div>
</div>

<?php if ($reports && mysqli_num_rows($reports) > 0): ?>
<div class="section">
  <div class="section-header">
    <h2 class="section-title">Daily Progress Reports</h2>
    <p class="section-subtitle">Latest updates from your construction site</p>
  </div>
  <div class="reports-list" style="display:flex; flex-direction:column; gap:1rem;">
    <?php while ($row = mysqli_fetch_assoc($reports)): ?>
    <div class="card fade-in" style="animation-delay:0.1s;">
      <div style="display:flex; align-items:flex-start; gap:1rem;">
        <div class="report-icon" style="width:44px; height:44px; background:var(--primary-light); color:var(--primary-dark); border-radius:var(--radius-md); display:flex; align-items:center; justify-content:center; font-size:1.5rem; flex-shrink:0;">
          📋
        </div>
        <div>
          <div class="report-date" style="font-family:var(--font-display); font-size:1.25rem; color:var(--primary); margin-bottom:0.25rem;">
            <?= htmlspecialchars($row['report_date']) ?>
          </div>
          <div class="report-text" style="color:var(--text-main); line-height:1.6;">
            <?= nl2br(htmlspecialchars($row['work_done'])) ?>
          </div>
        </div>
        <span class="badge badge-success" style="align-self:flex-start; margin-top:0.25rem;">Report</span>
      </div>
    </div>
    <?php endwhile; ?>
  </div>
</div>
<?php else: ?>
<div class="section">
  <div class="empty-state">
    <div class="empty-icon">📋</div>
    <div class="empty-title">No Reports Yet</div>
    <div class="empty-subtitle">Daily progress reports will appear here once work begins on your site.</div>
  </div>
</div>
<?php endif; ?>

<?php if ($images && mysqli_num_rows($images) > 0): ?>
<div class="section">
  <div class="section-header">
    <h2 class="section-title">Site Photos</h2>
    <p class="section-subtitle">Visual progress of your construction project</p>
  </div>
  <div class="image-grid" style="display:grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap:1rem;">
    <?php while ($img = mysqli_fetch_assoc($images)): ?>
    <div class="image-card" style="background:var(--bg-card); border:1px solid var(--slate-200); border-radius:var(--radius-lg); overflow:hidden; box-shadow:var(--shadow-sm); transition:var(--transition);">
      <img src="../uploads/<?= htmlspecialchars($img['image']) ?>" alt="Site Image" style="width:100%; height:160px; object-fit:cover;">
      <div style="padding:0.75rem; font-size:0.875rem; color:var(--text-muted); border-top:1px solid var(--slate-200);">
        <?= htmlspecialchars($img['image']) ?>
      </div>
    </div>
    <?php endwhile; ?>
  </div>
</div>
<?php else: ?>
<div class="section">
  <div class="empty-state">
    <div class="empty-icon">📷</div>
    <div class="empty-title">No Site Photos</div>
    <div class="empty-subtitle">Site images will appear here once the admin uploads them.</div>
  </div>
</div>
<?php endif; ?>

<?php
$page_content = ob_get_clean();
require_once __DIR__ . '/../includes/header.php';