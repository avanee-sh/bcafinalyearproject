
<?php
session_start();
include("../config.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Client Dashboard — Chief Builders & Planners</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root {
  --bg:       #f7f4ef;
  --card:     #ffffff;
  --dark:     #1a1208;
  --amber:    #e07b0a;
  --amber-lt: #fdf0dd;
  --amber-md: #f5a623;
  --text:     #1a1208;
  --muted:    #9a8878;
  --border:   #e8e0d4;
  --shadow:   0 2px 16px rgba(26,18,8,0.07);
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; }

body {
  font-family: 'DM Sans', sans-serif;
  background: var(--bg);
  color: var(--text);
  min-height: 100vh;
}

::-webkit-scrollbar { width: 6px; }
::-webkit-scrollbar-track { background: var(--bg); }
::-webkit-scrollbar-thumb { background: var(--amber); border-radius: 3px; }

/* ── TOPBAR ── */
header {
  background: var(--dark);
  padding: 0 40px;
  height: 60px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  position: sticky; top: 0; z-index: 50;
}
.logo {
  font-family: 'Bebas Neue', sans-serif;
  font-size: 20px;
  letter-spacing: 3px;
  color: var(--amber-md);
  display: flex;
  align-items: center;
  gap: 10px;
}
.logo-dot { width: 7px; height: 7px; background: var(--amber-md); border-radius: 50%; }
.header-right { display: flex; align-items: center; gap: 16px; font-size: 13px; color: #8a7a68; }
.avatar {
  width: 32px; height: 32px;
  background: var(--amber);
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  font-family: 'Bebas Neue', sans-serif;
  font-size: 13px; color: var(--dark); letter-spacing: 1px;
}
.logout-btn {
  font-size: 12px; color: #6a5a48; text-decoration: none;
  padding: 5px 12px; border: 1px solid #3a2a18;
  border-radius: 20px; transition: all 0.2s; font-weight: 500;
}
.logout-btn:hover { background: rgba(255,255,255,0.06); color: #ccc; }

/* ── HERO ── */
.hero {
  background: var(--dark);
  padding: 40px 40px 48px;
  position: relative; overflow: hidden;
}
.hero::before {
  content: '';
  position: absolute; inset: 0;
  background-image:
    repeating-linear-gradient(0deg, rgba(255,255,255,0.025) 0, rgba(255,255,255,0.025) 1px, transparent 0, transparent 48px),
    repeating-linear-gradient(90deg, rgba(255,255,255,0.025) 0, rgba(255,255,255,0.025) 1px, transparent 0, transparent 48px);
}
.hero-tape {
  height: 3px;
  background: repeating-linear-gradient(90deg, var(--amber-md) 0, var(--amber-md) 18px, transparent 18px, transparent 26px);
  margin-bottom: 32px; opacity: 0.7;
}
.hero-content { position: relative; z-index: 1; }
.hero-eyebrow {
  font-size: 11px; font-weight: 600; letter-spacing: 3px;
  text-transform: uppercase; color: var(--amber-md); margin-bottom: 10px;
}
.hero-title {
  font-family: 'Bebas Neue', sans-serif;
  font-size: 52px; letter-spacing: 2px; color: #fff; line-height: 1;
}
.hero-title span { color: var(--amber-md); }
.hero-sub { margin-top: 12px; font-size: 14px; color: #8a7a68; font-weight: 300; }

/* ── MAIN ── */
main { padding: 48px 40px; max-width: 1100px; }

.section-label {
  font-size: 11px; font-weight: 700; letter-spacing: 3px;
  text-transform: uppercase; color: var(--muted);
  margin-bottom: 20px; display: flex; align-items: center; gap: 10px;
}
.section-label::after {
  content: ''; flex: 1; height: 1px;
  background: var(--border); max-width: 240px;
}

/* ── REPORTS ── */
.reports-list {
  display: flex; flex-direction: column; gap: 14px;
  margin-bottom: 52px;
  animation: fadeUp 0.4s ease both;
}

.report-card {
  background: var(--card);
  border: 1px solid var(--border);
  border-radius: 12px;
  padding: 20px 24px;
  display: flex;
  align-items: flex-start;
  gap: 18px;
  box-shadow: var(--shadow);
  transition: transform 0.15s, box-shadow 0.15s;
  position: relative;
  overflow: hidden;
}
.report-card::left {
  content: '';
  position: absolute;
  left: 0; top: 0; bottom: 0;
  width: 3px;
  background: var(--amber);
}
.report-card:hover { transform: translateY(-2px); box-shadow: 0 6px 24px rgba(26,18,8,0.1); }

.report-icon {
  width: 42px; height: 42px;
  background: var(--amber-lt);
  border-radius: 10px;
  display: flex; align-items: center; justify-content: center;
  font-size: 18px; flex-shrink: 0;
}
.report-body { flex: 1; }
.report-date {
  font-family: 'Bebas Neue', sans-serif;
  font-size: 16px; letter-spacing: 1.5px;
  color: var(--amber); margin-bottom: 6px;
}
.report-text {
  font-size: 14px; color: var(--text);
  line-height: 1.6; font-weight: 400;
}
.report-badge {
  font-size: 11px; font-weight: 600;
  letter-spacing: 1px; text-transform: uppercase;
  background: var(--amber-lt); color: var(--amber);
  padding: 4px 10px; border-radius: 20px;
  flex-shrink: 0; align-self: flex-start; margin-top: 2px;
}

/* ── EMPTY STATE ── */
.empty-state {
  padding: 52px 24px;
  text-align: center;
  background: var(--card);
  border: 1px dashed var(--border);
  border-radius: 14px;
  margin-bottom: 52px;
}
.empty-icon { font-size: 40px; margin-bottom: 14px; }
.empty-title {
  font-family: 'Bebas Neue', sans-serif;
  font-size: 20px; letter-spacing: 1.5px;
  color: var(--text); margin-bottom: 6px;
}
.empty-sub { font-size: 13px; color: var(--muted); line-height: 1.6; }

/* ── IMAGE GRID ── */
.image-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
  gap: 16px;
  animation: fadeUp 0.4s 0.1s ease both;
  margin-bottom: 48px;
}

.image-card {
  background: var(--card);
  border: 1px solid var(--border);
  border-radius: 12px;
  overflow: hidden;
  box-shadow: var(--shadow);
  transition: transform 0.18s, box-shadow 0.18s;
}
.image-card:hover { transform: translateY(-4px); box-shadow: 0 8px 28px rgba(26,18,8,0.12); }

.image-card img {
  width: 100%; height: 160px;
  object-fit: cover; display: block;
  transition: transform 0.3s;
}
.image-card:hover img { transform: scale(1.04); }

.image-caption {
  padding: 10px 14px;
  font-size: 12px; color: var(--muted);
  font-weight: 500; border-top: 1px solid var(--border);
  display: flex; align-items: center; gap: 6px;
}
.image-caption::before {
  content: '📷';
  font-size: 12px;
}

/* ── FOOTER ── */
footer {
  margin-top: 20px;
  padding: 20px 40px;
  border-top: 1px solid var(--border);
  font-size: 12px; color: var(--muted);
  display: flex; align-items: center; justify-content: space-between;
}
.footer-logo {
  font-family: 'Bebas Neue', sans-serif;
  letter-spacing: 2px; color: var(--amber); font-size: 14px;
}

/* ── ANIMATIONS ── */
@keyframes fadeUp {
  from { opacity: 0; transform: translateY(18px); }
  to   { opacity: 1; transform: translateY(0); }
}

/* ── RESPONSIVE ── */
@media (max-width: 600px) {
  header, .hero, main, footer { padding-left: 20px; padding-right: 20px; }
  .hero-title { font-size: 38px; }
  .image-grid { grid-template-columns: 1fr 1fr; }
}
</style>
</head>
<body>

<!-- ── TOPBAR ── -->
<header>
  <div class="logo">
    <div class="logo-dot"></div>
    CBP
  </div>
  <div class="header-right">
    <div class="avatar">CL</div>
    <span>Client Portal</span>
    <a href="../logout.php" class="logout-btn">Logout</a>
  </div>
</header>

<!-- ── HERO ── -->

<!-- ── MAIN ── -->
<main>

  <!-- REPORTS -->
  <div class="section-label">Daily Reports</div>

  <?php
  $r = mysqli_query($conn, "SELECT * FROM daily_reports ORDER BY report_date DESC");
  $report_count = mysqli_num_rows($r);

  if ($report_count > 0): ?>
    <div class="reports-list">
      <?php while ($row = mysqli_fetch_assoc($r)): ?>
      <div class="report-card">
        <div class="report-icon">📋</div>
        <div class="report-body">
          <div class="report-date"><?= htmlspecialchars($row['report_date']) ?></div>
          <div class="report-text"><?= htmlspecialchars($row['work_done']) ?></div>
        </div>
        <div class="report-badge">Report</div>
      </div>
      <?php endwhile; ?>
    </div>

  <?php else: ?>
    <div class="empty-state">
      <div class="empty-icon">📋</div>
      <div class="empty-title">No Reports Yet</div>
      <div class="empty-sub">Daily progress reports will appear here<br>once your site work begins.</div>
    </div>
  <?php endif; ?>

  <!-- IMAGES -->
 

<!-- ── FOOTER ── -->
<footer>
  <div class="footer-logo">Chief Builders & Planners</div>
  <div>Client Portal · <?= date('Y') ?></div>
</footer>

</body>
</html>