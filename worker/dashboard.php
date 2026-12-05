<?php
session_start();
include("../config.php");

$worker_id = $_SESSION['user_id'] ?? 0;

// --------------------
// FETCH WORKER DETAILS
// --------------------
$w = $conn->prepare("SELECT * FROM workers WHERE id=?");
if (!$w) {
    die("Worker Query Error: " . $conn->error);
}
$w->bind_param("i", $worker_id);
$w->execute();
$worker = $w->get_result()->fetch_assoc();
$w->close();

$name = $worker['name'] ?? 'Worker';

// --------------------
// MARK TASK COMPLETED
// --------------------
if (isset($_GET['complete'])) {
    $tid = intval($_GET['complete']);

    $stmt = $conn->prepare("
        UPDATE work_assignments 
        SET status='completed' 
        WHERE id=? AND worker_id=?
    ");
    if (!$stmt) {
        die("Update Error: " . $conn->error);
    }

    $stmt->bind_param("ii", $tid, $worker_id);
    $stmt->execute();
    $stmt->close();

    header("Location: dashboard.php");
    exit;
}

// --------------------
// FETCH TASKS
// --------------------
$tasks = $conn->prepare("
    SELECT wa.*, s.site_name 
    FROM work_assignments wa
    LEFT JOIN sites s ON wa.site_id = s.id
    WHERE wa.worker_id = ?
");

if (!$tasks) {
    die("Tasks Query Error: " . $conn->error);
}

$tasks->bind_param("i", $worker_id);
$tasks->execute();
$rows = $tasks->get_result();

// --------------------
// COUNTS
// --------------------
$pending = 0;
$completed = 0;

$res1 = mysqli_query($conn,
    "SELECT COUNT(*) as c FROM work_assignments 
     WHERE worker_id=$worker_id AND status='pending'"
);
if ($res1) {
    $pending = mysqli_fetch_assoc($res1)['c'];
}

$res2 = mysqli_query($conn,
    "SELECT COUNT(*) as c FROM work_assignments 
     WHERE worker_id=$worker_id AND status='completed'"
);
if ($res2) {
    $completed = mysqli_fetch_assoc($res2)['c'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Worker Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">

<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: 'DM Sans', sans-serif; background: #f7f4ef; color: #1a1208; }

header {
  background: #1a1208;
  padding: 0 32px;
  height: 56px;
  display: flex;
  align-items: center;
  justify-content: space-between;
}
.logo { font-family: 'Bebas Neue'; color: #f5a623; }

.header-right { display: flex; gap: 12px; align-items: center; }
.logout-btn { text-decoration: none; color: #ccc; }

.hero {
  background: #1a1208;
  padding: 30px;
  color: #fff;
}
.hero span { color: #f5a623; }

.stats {
  display: flex;
  gap: 20px;
  margin-top: 10px;
}
.stat {
  background: #333;
  padding: 10px 15px;
  border-radius: 8px;
}
.green { color: #4caf50; }

main { padding: 30px; }

.task {
  background: #fff;
  padding: 15px;
  margin-bottom: 12px;
  border-left: 5px solid #e07b0a;
  border-radius: 6px;
}
.task.done {
  border-left-color: #4caf50;
  opacity: 0.7;
}

.done-btn {
  display: inline-block;
  margin-top: 8px;
  background: #4caf50;
  color: #fff;
  padding: 6px 12px;
  text-decoration: none;
  border-radius: 4px;
}
.done-btn:hover {
  background: #388e3c;
}

.empty {
  text-align: center;
  margin-top: 40px;
  color: #888;
}
</style>
</head>

<body>

<header>
  <div class="logo">CBP</div>
  <div class="header-right">
    <span><?= htmlspecialchars($name) ?></span>
    <a href="../index.php" class="logout-btn">Logout</a>
  </div>
</header>

<div class="hero">
  <h2>Hello, <span><?= htmlspecialchars($name) ?></span></h2>

  <div class="stats">
    <div class="stat">Pending: <?= $pending ?></div>
    <div class="stat green">Completed: <?= $completed ?></div>
  </div>
</div>

<main>

<h3>Assigned Tasks</h3>

<?php
$has = false;

while ($t = $rows->fetch_assoc()):
    $has = true;
    $done = ($t['status'] === 'completed');
?>

<div class="task <?= $done ? 'done' : '' ?>">
    <strong><?= htmlspecialchars($t['task'] ?? 'No Task') ?></strong><br>

    Site: <?= htmlspecialchars($t['site_name'] ?? '-') ?><br>
    Status: <?= htmlspecialchars($t['status'] ?? 'pending') ?>

    <?php if (!$done): ?>
        <br>
        <a href="?complete=<?= $t['id'] ?>" 
           class="done-btn"
           onclick="return confirm('Mark as completed?')">
           ✔ Mark Done
        </a>
    <?php endif; ?>
</div>

<?php endwhile; ?>

<?php if (!$has): ?>
<div class="empty">
    <h3>No Tasks Yet</h3>
    <p>Admin has not assigned any work.</p>
</div>
<?php endif; ?>

</main>

</body>
</html>