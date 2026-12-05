<?php
session_start();
include("../config.php");

// Delete worker
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM workers WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: view_workers.php");
    exit;
}

// Assign work to ONE specific worker
$success = "";
$error   = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['assign'])) {
    $worker_id = intval($_POST['worker_id'] ?? 0);
    $task      = trim($_POST['task']        ?? '');
    $site_id   = intval($_POST['site_id']   ?? 0);
    $due_date  = $_POST['due_date']         ?? '';

    if ($task === '' || $site_id === 0 || $worker_id === 0) {
        $error = "Worker, site and task are all required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO work_assignments (worker_id, site_id, task, due_date, status) VALUES (?, ?, ?, ?, 'pending')");
        $stmt->bind_param("iiss", $worker_id, $site_id, $task, $due_date);
        if ($stmt->execute()) {
            $wn = $conn->prepare("SELECT name FROM workers WHERE id=?");
            $wn->bind_param("i", $worker_id);
            $wn->execute();
            $wn->bind_result($wname);
            $wn->fetch();
            $wn->close();
            $success = "Work assigned to <strong>" . htmlspecialchars($wname) . "</strong> successfully!";
        } else {
            $error = "Database error: " . htmlspecialchars($conn->error);
        }
        $stmt->close();
    }
}

// Fetch workers
$result = mysqli_query($conn, "SELECT * FROM workers ORDER BY id DESC");
$total  = mysqli_num_rows($result);

// Fetch sites into array
$sites_q = mysqli_query($conn, "SELECT id, site_name FROM sites ORDER BY site_name ASC");
$sites_arr = [];
while ($s = mysqli_fetch_assoc($sites_q)) {
    $sites_arr[] = $s;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Workers — Chief Builders & Planners</title>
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
body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; }
::-webkit-scrollbar { width: 6px; }
::-webkit-scrollbar-thumb { background: var(--amber); border-radius: 3px; }

header {
  background: var(--dark); padding: 0 40px; height: 60px;
  display: flex; align-items: center; justify-content: space-between;
  position: sticky; top: 0; z-index: 50;
}
.logo {
  font-family: 'Bebas Neue', sans-serif; font-size: 20px;
  letter-spacing: 3px; color: var(--amber-md);
  display: flex; align-items: center; gap: 10px;
}
.logo-dot { width: 7px; height: 7px; background: var(--amber-md); border-radius: 50%; }
.header-right { display: flex; align-items: center; gap: 14px; font-size: 13px; color: #8a7a68; }
.logout-btn {
  font-size: 12px; color: #6a5a48; text-decoration: none;
  padding: 5px 12px; border: 1px solid #3a2a18; border-radius: 20px; font-weight: 500;
}
.logout-btn:hover { color: #ccc; }

.hero {
  background: var(--dark); padding: 36px 40px 44px; position: relative; overflow: hidden;
}
.hero::before {
  content: ''; position: absolute; inset: 0;
  background-image:
    repeating-linear-gradient(0deg, rgba(255,255,255,0.025) 0, rgba(255,255,255,0.025) 1px, transparent 0, transparent 48px),
    repeating-linear-gradient(90deg, rgba(255,255,255,0.025) 0, rgba(255,255,255,0.025) 1px, transparent 0, transparent 48px);
}
.hero-tape {
  height: 3px; margin-bottom: 28px; opacity: 0.7;
  background: repeating-linear-gradient(90deg, var(--amber-md) 0, var(--amber-md) 18px, transparent 18px, transparent 26px);
}
.hero-content { position: relative; z-index: 1; display: flex; align-items: flex-end; justify-content: space-between; flex-wrap: wrap; gap: 20px; }
.hero-eyebrow { font-size: 11px; font-weight: 600; letter-spacing: 3px; text-transform: uppercase; color: var(--amber-md); margin-bottom: 8px; }
.hero-title { font-family: 'Bebas Neue', sans-serif; font-size: 48px; letter-spacing: 2px; color: #fff; line-height: 1; }
.hero-title span { color: var(--amber-md); }
.hero-sub { margin-top: 10px; font-size: 14px; color: #8a7a68; }
.hero-stat {
  background: rgba(255,255,255,0.05); border: 1px solid rgba(245,166,35,0.2);
  border-radius: 10px; padding: 14px 22px; text-align: center;
}
.stat-val { font-family: 'Bebas Neue', sans-serif; font-size: 36px; color: var(--amber-md); }
.stat-lbl { font-size: 11px; color: #6a5a48; letter-spacing: 2px; text-transform: uppercase; font-weight: 600; }

main { padding: 40px; max-width: 1100px; }

.back-link {
  display: inline-flex; align-items: center; gap: 6px;
  font-size: 13px; color: var(--muted); text-decoration: none;
  margin-bottom: 28px; font-weight: 500; transition: color 0.2s;
}
.back-link:hover { color: var(--amber); }

.alert {
  display: flex; align-items: center; gap: 12px;
  padding: 14px 18px; border-radius: 8px;
  font-size: 14px; margin-bottom: 24px; font-weight: 500;
}
.alert-success { background: #f0faf0; border: 1px solid #a5d6a7; color: #2e7d32; }
.alert-error   { background: #fff0f0; border: 1px solid #ef9a9a; color: #c62828; }

.section-label {
  font-size: 11px; font-weight: 700; letter-spacing: 3px;
  text-transform: uppercase; color: var(--muted);
  margin-bottom: 16px; display: flex; align-items: center; gap: 10px;
}
.section-label::after { content: ''; flex: 1; height: 1px; background: var(--border); max-width: 240px; }

.table-card {
  background: var(--card); border: 1px solid var(--border);
  border-radius: 14px; overflow: hidden; box-shadow: var(--shadow);
}
.table-header {
  padding: 18px 24px; border-bottom: 1px solid var(--border);
  display: flex; align-items: center; justify-content: space-between;
  background: #faf8f5;
}
.table-title { font-family: 'Bebas Neue', sans-serif; font-size: 20px; letter-spacing: 1.5px; }
.add-btn {
  display: inline-flex; align-items: center; gap: 6px;
  padding: 8px 16px; background: var(--amber);
  border-radius: 7px; font-size: 13px; font-weight: 600;
  color: var(--dark); text-decoration: none; transition: opacity 0.2s;
}
.add-btn:hover { opacity: 0.85; }

table { width: 100%; border-collapse: collapse; }
th {
  background: var(--amber-lt); padding: 12px 16px; text-align: left;
  font-size: 11px; font-weight: 700; letter-spacing: 2px;
  text-transform: uppercase; color: #a08060;
}
td { padding: 14px 16px; border-bottom: 1px solid var(--border); font-size: 14px; vertical-align: middle; }
tr:last-child td { border-bottom: none; }
tr:hover > td { background: #faf7f2; }

.worker-name { font-weight: 600; display: flex; align-items: center; gap: 8px; }
.worker-avatar {
  width: 32px; height: 32px; background: var(--amber-lt);
  border-radius: 50%; display: flex; align-items: center; justify-content: center;
  font-size: 12px; font-weight: 700; color: var(--amber); flex-shrink: 0;
}
.action-btns { display: flex; gap: 8px; flex-wrap: wrap; }

.assign-btn {
  font-size: 12px; font-weight: 600; padding: 6px 14px;
  background: var(--amber-lt); color: var(--amber);
  border: 1px solid #f5c87a; border-radius: 6px;
  cursor: pointer; font-family: 'DM Sans', sans-serif;
  transition: background 0.15s;
}
.assign-btn:hover { background: #fce8c0; }
.assign-btn.active { background: var(--amber); color: var(--dark); }

.delete-btn {
  color: #c62828; text-decoration: none; font-size: 12px;
  font-weight: 600; padding: 6px 12px; border-radius: 6px;
  border: 1px solid #ffd0d0; background: #fff5f5; transition: background 0.15s;
}
.delete-btn:hover { background: #ffd0d0; }

/* INLINE ASSIGN FORM */
.assign-row { display: none; }
.assign-row.open { display: table-row; }
.assign-form-wrap {
  padding: 20px 20px 20px 60px;
  background: #fffbf3;
  border-top: 2px dashed #f0d9b5;
}
.assign-form-title {
  font-family: 'Bebas Neue', sans-serif; font-size: 16px;
  letter-spacing: 1.5px; color: var(--amber); margin-bottom: 14px;
}
.assign-grid {
  display: grid;
  grid-template-columns: 2fr 1fr 1fr auto;
  gap: 12px; align-items: flex-end;
}
.fg { display: flex; flex-direction: column; gap: 5px; }
.fl { font-size: 10px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: #a08060; }
.fi {
  background: #fff; border: 1.5px solid var(--border);
  border-radius: 7px; padding: 9px 12px; font-size: 13px;
  color: var(--text); font-family: 'DM Sans', sans-serif;
  outline: none; appearance: none; -webkit-appearance: none;
  transition: border-color 0.2s; width: 100%;
}
.fi:focus { border-color: var(--amber); }
.fi::placeholder { color: #baa898; }
select.fi { cursor: pointer; }
.btn-save {
  padding: 10px 22px;
  background: linear-gradient(135deg, var(--amber-md), var(--amber));
  border: none; border-radius: 7px;
  font-family: 'Bebas Neue', sans-serif; font-size: 16px;
  letter-spacing: 1.5px; color: var(--dark);
  cursor: pointer; transition: opacity 0.2s; white-space: nowrap;
}
.btn-save:hover { opacity: 0.88; }

.empty-row td { text-align: center; padding: 48px; color: var(--muted); }

footer {
  margin-top: 40px; padding: 18px 40px;
  border-top: 1px solid var(--border);
  font-size: 12px; color: var(--muted);
  display: flex; align-items: center; justify-content: space-between;
}
.footer-logo { font-family: 'Bebas Neue', sans-serif; letter-spacing: 2px; color: var(--amber); font-size: 14px; }

@media (max-width: 768px) {
  header, main, footer { padding-left: 20px; padding-right: 20px; }
  .assign-grid { grid-template-columns: 1fr; }
  .hero-content { flex-direction: column; }
  .assign-form-wrap { padding: 16px; }
}
</style>
</head>
<body>

<header>
  <div class="logo"><div class="logo-dot"></div> CBP</div>
  <div class="header-right">
    <span>Admin</span>
    <a href="logout.php" class="logout-btn">Logout</a>
  </div>
</header>

<div class="hero">
  <div class="hero-tape"></div>
  <div class="hero-content">
    <div>
      <div class="hero-eyebrow">Admin Panel · Workers</div>
      <div class="hero-title">Manage<br><span>Workers</span></div>
      <div class="hero-sub">Click "Assign Work" on any worker row to give them a task.</div>
    </div>
    <div class="hero-stat">
      <div class="stat-val"><?= $total ?></div>
      <div class="stat-lbl">Total Workers</div>
    </div>
  </div>
</div>

<main>
  <a href="dashboard.php" class="back-link">← Back to Dashboard</a>

  <?php if ($success): ?>
  <div class="alert alert-success">✅ &nbsp;<?= $success ?></div>
  <?php endif; ?>
  <?php if ($error): ?>
  <div class="alert alert-error">⚠️ &nbsp;<?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <div class="section-label">All Workers</div>

  <div class="table-card">
    <div class="table-header">
      <div class="table-title">Worker List</div>
      <a href="add_worker.php" class="add-btn">＋ Add Worker</a>
    </div>

    <table>
      <tr>
        <th>#</th>
<th>Name</th>
<th>Phone</th>
<th>Email</th>
<th>Current Task</th>
<th>Status</th>
<th>Actions</th>
      </tr>

      <?php
      $has = false;
      while ($row = mysqli_fetch_assoc($result)):
        $has = true;
        $wid = $row['id'];
        $initials = strtoupper(substr($row['name'], 0, 2));
      ?>

      <!-- WORKER ROW -->
      <tr>
        <td style="color:var(--muted);font-size:13px;">#<?= $wid ?></td>
        <td>
          <div class="worker-name">
            <div class="worker-avatar"><?= $initials ?></div>
            <?= htmlspecialchars($row['name']) ?>
          </div>
        </td>
        <td><?= htmlspecialchars($row['phone'] ?? '—') ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>

<?php
$task_q = mysqli_query($conn,
"SELECT * FROM work_assignments
WHERE worker_id='$wid'
ORDER BY id DESC
LIMIT 1");

$task = mysqli_fetch_assoc($task_q);
?>

<td>
<?= htmlspecialchars($task['task'] ?? 'No Task') ?>
</td>

<td>

<?php
if(!$task){
    echo "<span style='color:gray'>No Task</span>";
}
elseif($task['status']=='pending'){
    echo "<span style='color:orange;font-weight:bold'>Pending</span>";
}
elseif($task['status']=='completed'){
    echo "<span style='color:green;font-weight:bold'>Completed</span>";
}
?>

</td>

<td>
          <div class="action-btns">
            <button class="assign-btn" id="btn-<?= $wid ?>" onclick="toggleAssign(<?= $wid ?>)">
              📋 Assign Work
            </button>
            <a href="?delete=<?= $wid ?>"
               class="delete-btn"
               onclick="return confirm('Delete <?= htmlspecialchars($row['name']) ?>?')">
              🗑 Delete
            </a>
          </div>
        </td>
      </tr>

      <!-- INLINE ASSIGN FORM ROW -->
      <tr class="assign-row" id="assign-<?= $wid ?>">
        <td colspan="7">
          <div class="assign-form-wrap">
            <div class="assign-form-title">📋 Assign Task to <?= htmlspecialchars($row['name']) ?></div>
            <form method="POST">
              <input type="hidden" name="worker_id" value="<?= $wid ?>">
              <div class="assign-grid">

                <div class="fg">
                  <label class="fl">Task Description *</label>
                  <input type="text" name="task" class="fi"
                    placeholder="e.g. Lay concrete on Block B" required>
                </div>

                <div class="fg">
                  <label class="fl">Site *</label>
                  <select name="site_id" class="fi" required>
                    <option value="">— Select Site —</option>
                    <?php foreach ($sites_arr as $s): ?>
                    <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['site_name']) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="fg">
                  <label class="fl">Due Date</label>
                  <input type="date" name="due_date" class="fi">
                </div>

                <div class="fg">
                  <button type="submit" name="assign" class="btn-save">✔ Save</button>
                </div>

              </div>
            </form>
          </div>
        </td>
      </tr>

      <?php endwhile; ?>

      <?php if (!$has): ?>
      <tr class="empty-row">
        <td colspan="5">
          <div style="font-size:32px;margin-bottom:10px;">👷</div>
          No workers yet.
          <a href="add_worker.php" style="color:var(--amber);font-weight:600;">Add one →</a>
        </td>
      </tr>
      <?php endif; ?>

    </table>
  </div>
</main>

<footer>
  <div class="footer-logo">Chief Builders & Planners</div>
  <div>Admin Panel · <?= date('Y') ?></div>
</footer>

<script>
function toggleAssign(id) {
  const row = document.getElementById('assign-' + id);
  const btn = document.getElementById('btn-' + id);
  const isOpen = row.classList.contains('open');

  // Close all first
  document.querySelectorAll('.assign-row').forEach(r => r.classList.remove('open'));
  document.querySelectorAll('.assign-btn').forEach(b => b.classList.remove('active'));

  // Open this one if it was closed
  if (!isOpen) {
    row.classList.add('open');
    btn.classList.add('active');
    row.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }
}
</script>

</body>
</html>
