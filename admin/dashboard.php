<?php 
session_start();
include("../config.php"); 

// Sites count
$sites_result = mysqli_query($conn, "SELECT * FROM sites");
$sites = $sites_result ? mysqli_num_rows($sites_result) : 0;

// Workers count
$workers_result = mysqli_query($conn, "SELECT * FROM workers");
$workers = $workers_result ? mysqli_num_rows($workers_result) : 0;

// Reports today
$today = date('Y-m-d');
$reports_result = mysqli_query($conn, 
"SELECT * FROM reports WHERE report_date='$today'");
$reports_today = $reports_result ? mysqli_num_rows($reports_result) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard — Chief Builders & Planners</title>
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
.logo-dot {
  width: 7px; height: 7px;
  background: var(--amber-md);
  border-radius: 50%;
}

.header-right {
  display: flex;
  align-items: center;
  gap: 16px;
  font-size: 13px;
  color: #8a7a68;
}

.avatar {
  width: 32px; height: 32px;
  background: var(--amber);
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  font-family: 'Bebas Neue', sans-serif;
  font-size: 13px;
  color: var(--dark);
  letter-spacing: 1px;
}

.logout-btn {
  font-size: 12px;
  color: #6a5a48;
  text-decoration: none;
  padding: 5px 12px;
  border: 1px solid #3a2a18;
  border-radius: 20px;
  transition: all 0.2s;
  font-weight: 500;
}
.logout-btn:hover { background: rgba(255,255,255,0.06); color: #ccc; }

/* ── HERO STRIP ── */
.hero {
  background: var(--dark);
  padding: 40px 40px 48px;
  position: relative;
  overflow: hidden;
}

.hero::before {
  content: '';
  position: absolute;
  inset: 0;
  background-image:
    repeating-linear-gradient(0deg, rgba(255,255,255,0.025) 0, rgba(255,255,255,0.025) 1px, transparent 0, transparent 48px),
    repeating-linear-gradient(90deg, rgba(255,255,255,0.025) 0, rgba(255,255,255,0.025) 1px, transparent 0, transparent 48px);
}

.hero-tape {
  height: 3px;
  background: repeating-linear-gradient(90deg, var(--amber-md) 0, var(--amber-md) 18px, transparent 18px, transparent 26px);
  margin-bottom: 32px;
  opacity: 0.7;
}

.hero-content { position: relative; z-index: 1; }

.hero-eyebrow {
  font-size: 11px;
  font-weight: 600;
  letter-spacing: 3px;
  text-transform: uppercase;
  color: var(--amber-md);
  margin-bottom: 10px;
}

.hero-title {
  font-family: 'Bebas Neue', sans-serif;
  font-size: 52px;
  letter-spacing: 2px;
  color: #fff;
  line-height: 1;
}
.hero-title span { color: var(--amber-md); }

.hero-sub {
  margin-top: 12px;
  font-size: 14px;
  color: #8a7a68;
  font-weight: 300;
  letter-spacing: 0.3px;
}

.hero-meta {
  display: flex;
  gap: 24px;
  margin-top: 28px;
  flex-wrap: wrap;
}
.meta-item {
  display: flex;
  flex-direction: column;
  gap: 2px;
}
.meta-val {
  font-family: 'Bebas Neue', sans-serif;
  font-size: 28px;
  letter-spacing: 1px;
  color: var(--amber-md);
}
.meta-lbl {
  font-size: 11px;
  color: #6a5a48;
  font-weight: 500;
  letter-spacing: 1.5px;
  text-transform: uppercase;
}

/* ── MAIN ── */
main {
  padding: 48px 40px;
  max-width: 960px;
}

.section-label {
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 3px;
  text-transform: uppercase;
  color: var(--muted);
  margin-bottom: 20px;
  display: flex;
  align-items: center;
  gap: 10px;
}
.section-label::after {
  content: '';
  flex: 1;
  height: 1px;
  background: var(--border);
  max-width: 240px;
}

/* ── ACTION GRID ── */
.action-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 16px;
  margin-bottom: 48px;
}

.action-card {
  background: var(--card);
  border: 1px solid var(--border);
  border-radius: 14px;
  padding: 28px 24px;
  text-decoration: none;
  color: var(--text);
  display: flex;
  flex-direction: column;
  gap: 14px;
  transition: transform 0.18s, box-shadow 0.18s, border-color 0.18s;
  box-shadow: var(--shadow);
  position: relative;
  overflow: hidden;
  animation: fadeUp 0.4s ease both;
}
.action-card:nth-child(1) { animation-delay: 0.05s; }
.action-card:nth-child(2) { animation-delay: 0.10s; }
.action-card:nth-child(3) { animation-delay: 0.15s; }
.action-card:nth-child(4) { animation-delay: 0.20s; }

.action-card::before {
  content: '';
  position: absolute;
  bottom: 0; left: 0; right: 0;
  height: 3px;
  background: linear-gradient(90deg, var(--amber), var(--amber-md));
  transform: scaleX(0);
  transform-origin: left;
  transition: transform 0.25s ease;
}
.action-card:hover { transform: translateY(-4px); box-shadow: 0 8px 32px rgba(26,18,8,0.12); border-color: #d4c4b0; }
.action-card:hover::before { transform: scaleX(1); }

.card-icon {
  width: 46px; height: 46px;
  background: var(--amber-lt);
  border-radius: 12px;
  display: flex; align-items: center; justify-content: center;
  font-size: 20px;
  flex-shrink: 0;
}

.card-name {
  font-family: 'Bebas Neue', sans-serif;
  font-size: 20px;
  letter-spacing: 1.5px;
  color: var(--text);
}
.card-desc {
  font-size: 12px;
  color: var(--muted);
  font-weight: 400;
  line-height: 1.5;
  margin-top: -6px;
}
.card-arrow {
  margin-top: auto;
  font-size: 18px;
  color: var(--border);
  transition: color 0.2s, transform 0.2s;
}
.action-card:hover .card-arrow { color: var(--amber); transform: translateX(4px); }

/* ── RECENT SECTION ── */
.recent-strip {
  background: var(--card);
  border: 1px solid var(--border);
  border-radius: 14px;
  overflow: hidden;
  box-shadow: var(--shadow);
  animation: fadeUp 0.4s 0.25s ease both;
}
.recent-header {
  padding: 18px 24px;
  border-bottom: 1px solid var(--border);
  display: flex;
  align-items: center;
  justify-content: space-between;
}
.recent-title {
  font-family: 'Bebas Neue', sans-serif;
  font-size: 18px;
  letter-spacing: 1.5px;
  color: var(--text);
}
.recent-link {
  font-size: 12px;
  color: var(--amber);
  text-decoration: none;
  font-weight: 600;
}
.recent-link:hover { text-decoration: underline; }

.activity-list { padding: 8px 0; }
.activity-item {
  display: flex;
  align-items: center;
  gap: 14px;
  padding: 14px 24px;
  border-bottom: 1px solid var(--border);
  transition: background 0.15s;
}
.activity-item:last-child { border-bottom: none; }
.activity-item:hover { background: #faf7f2; }

.act-dot {
  width: 8px; height: 8px;
  border-radius: 50%;
  flex-shrink: 0;
}
.dot-amber { background: var(--amber); }
.dot-green { background: #4caf50; }
.dot-blue  { background: #2196f3; }

.act-text {
  flex: 1;
  font-size: 13px;
  color: var(--text);
}
.act-text span { font-weight: 600; }
.act-time {
  font-size: 11px;
  color: var(--muted);
}

/* ── FOOTER ── */
footer {
  margin-top: 40px;
  padding: 20px 40px;
  border-top: 1px solid var(--border);
  font-size: 12px;
  color: var(--muted);
  display: flex;
  align-items: center;
  justify-content: space-between;
}
.footer-logo {
  font-family: 'Bebas Neue', sans-serif;
  letter-spacing: 2px;
  color: var(--amber);
  font-size: 14px;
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
  .action-grid { grid-template-columns: 1fr 1fr; }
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
    <div class="avatar">AD</div>
    <span>Administrator</span>
    <a href="http://localhost/construction/index.php" class="logout-btn">Logout</a>
  </div>
</header>

<!-- ── HERO ── -->
<div class="hero">
  <div class="hero-tape"></div>
  <div class="hero-content">
    <div class="hero-eyebrow">Admin Panel · Chief Builders & Planners</div>
    <div class="hero-title">Welcome<br><span>Dashboard</span></div>
    <div class="hero-sub">Manage your sites, workers, reports and media from one place.</div>
    <div class="hero-meta">
      <div class="meta-item">
        <div class="meta-val"><?php echo $sites; ?></div>
        <div class="meta-lbl">Active Sites</div>
      </div>
      <div class="meta-item">
        <div class="meta-val"><?php echo $workers; ?></div>
        <div class="meta-lbl">Workers</div>
      </div>
      <div class="meta-item">
        <div class="meta-val"><?php echo $reports_today;?></div>
        <div class="meta-lbl">Reports Today</div>
      </div>
    </div>
  </div>
</div>

<!-- ── MAIN ── -->
<main>

  <div class="section-label">Quick Actions</div>

  <!-- Action Cards -->
  <div class="action-grid">

    <a href="add_worker.php" class="action-card">
      <div class="card-icon">👷</div>
      <div>
        <div class="card-name">Add Worker</div>
        <div class="card-desc">Register a new worker with role and site assignment.</div>
      </div>
      <div class="card-arrow">→</div>
    </a>

    <a href="add_site.php" class="action-card">
      <div class="card-icon">📍</div>
      <div>
        <div class="card-name">Add  & View Site</div>
        <div class="card-desc">Create a new construction site  and See view site status </div>
      </div>
      <div class="card-arrow">→</div>
    </a>

    <a href="add_report.php" class="action-card">
      <div class="card-icon">📋</div>
      <div>
        <div class="card-name">Daily Report</div>
        <div class="card-desc">Submit and view daily progress reports by site.</div>
      </div>
      <div class="card-arrow">→</div>
    </a>

    <a href="view_workers.php" class="action-card">
  <div class="card-icon">👥</div>
  <div>
    <div class="card-name">VIEW WORKERS</div>
    <div class="card-desc">View all workers and manage their details.</div>
  </div>
  <div class="card-arrow">→</div>
</a>
  </div>


</main>

<!-- ── FOOTER ── -->
<footer>
  <div class="footer-logo">Chief Builders & Planners</div>
  
</footer>

</body>
</html>