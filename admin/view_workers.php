<?php
require_once "../includes/auth.php";
require_once "../config.php";
require_role('admin');

$page_title = "Manage Workers";
$page_subtitle = "View workers, assign tasks, and track progress";

// Delete worker
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM workers WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: view_workers.php");
    exit;
}

// Assign work
$success = "";
$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['assign'])) {
    verify_csrf($_POST['csrf_token'] ?? '');
    $worker_id = (int)($_POST['worker_id'] ?? 0);
    $task = trim($_POST['task'] ?? '');
    $site_id = (int)($_POST['site_id'] ?? 0);
    $due_date = $_POST['due_date'] ?? '';

    if ($task === '' || $site_id === 0 || $worker_id === 0) {
        $error = "Worker, site, and task are all required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO work_assignments (worker_id, site_id, task, due_date, status) VALUES (?, ?, ?, ?, 'pending')");
        $stmt->bind_param("iiss", $worker_id, $site_id, $task, $due_date);
        if ($stmt->execute()) {
            $success = "Work assigned successfully!";
        } else {
            $error = "Database error: " . htmlspecialchars($conn->error);
        }
        $stmt->close();
    }
}

// Fetch workers
$result = mysqli_query($conn, "SELECT * FROM workers ORDER BY id DESC");
$total = $result ? mysqli_num_rows($result) : 0;

// Fetch sites
$sites_arr = [];
$sites_q = mysqli_query($conn, "SELECT id, site_name FROM sites ORDER BY site_name ASC");
while ($s = mysqli_fetch_assoc($sites_q)) {
    $sites_arr[] = $s;
}

ob_start();
?>

<!-- Stats -->
<div class="stats-grid">
  <div class="stat-card fade-in">
    <div class="stat-icon">👷</div>
    <div class="stat-value"><?= $total ?></div>
    <div class="stat-label">Total Workers</div>
  </div>
  <div class="stat-card fade-in" style="animation-delay: 0.1s;">
    <div class="stat-icon">🏗️</div>
    <div class="stat-value"><?= count($sites_arr) ?></div>
    <div class="stat-label">Available Sites</div>
  </div>
</div>

<?php if ($success): ?>
<div class="alert alert-success">
  <i class="fas fa-check-circle"></i>
  <?= htmlspecialchars($success) ?>
</div>
<?php endif; ?>

<?php if ($error): ?>
<div class="alert alert-error">
  <i class="fas fa-exclamation-circle"></i>
  <?= htmlspecialchars($error) ?>
</div>
<?php endif; ?>

<div class="section-header">
  <div>
    <h2 class="section-title">All Workers</h2>
    <p class="section-subtitle">Click "Assign Work" on any worker to give them a task</p>
  </div>
  <a href="add_worker.php" class="btn btn-primary">
    <i class="fas fa-user-plus"></i> Add Worker
  </a>
</div>

<div class="section">
  <div class="table-wrapper">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Phone</th>
          <th>Email</th>
          <th>Current Task</th>
          <th>Status</th>
          <th style="width:200px;">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $has = false;
        if ($result):
        while ($row = mysqli_fetch_assoc($result)):
            $has = true;
            $wid = (int)$row['id'];
            $initials = strtoupper(substr($row['name'], 0, 2));
        ?>
        <tr>
          <td style="color:var(--slate-500); font-size:0.875rem;">#<?= $wid ?></td>
          <td>
            <div style="display:flex; align-items:center; gap:0.75rem;">
              <div class="user-avatar" style="width:32px; height:32px; font-size:0.75rem;">
                <?= htmlspecialchars($initials) ?>
              </div>
              <div>
                <div style="font-weight:600; color:var(--text-main);"><?= htmlspecialchars($row['name']) ?></div>
                <div style="font-size:0.75rem; color:var(--text-muted);">Worker</div>
              </div>
            </div>
          </td>
          <td><?= htmlspecialchars($row['phone'] ?? '—') ?></td>
          <td><?= htmlspecialchars($row['email']) ?></td>
          <td>
            <?php
            $task_q = mysqli_query($conn, "SELECT * FROM work_assignments WHERE worker_id='$wid' ORDER BY id DESC LIMIT 1");
            $task = mysqli_fetch_assoc($task_q);
            ?>
            <?= htmlspecialchars($task['task'] ?? 'No Task') ?>
          </td>
          <td>
            <?php
            if (!$task) {
                echo "<span class='badge badge-slate'>No Task</span>";
            } elseif ($task['status'] === 'pending') {
                echo "<span class='badge badge-warning'>Pending</span>";
            } elseif ($task['status'] === 'completed') {
                echo "<span class='badge badge-success'>Completed</span>";
            }
            ?>
          </td>
          <td>
            <div style="display:flex; gap:0.5rem;">
              <button class="btn btn-outline btn-sm" onclick="toggleAssign(<?= $wid ?>)" id="btn-<?= $wid ?>">
                <i class="fas fa-clipboard"></i> Assign
              </button>
              <a href="?delete=<?= $wid ?>" class="btn btn-danger btn-sm"
                 onclick="return confirm('Delete <?= htmlspecialchars($row['name']) ?>?')">
                <i class="fas fa-trash"></i>
              </a>
            </div>
            <!-- Inline assign form -->
            <tr id="assign-<?= $wid ?>" style="display:none;">
              <td colspan="7">
                <div style="padding:1.5rem; background:var(--slate-50); border-radius:var(--radius-md); border-top:2px dashed var(--slate-200);">
                  <h4 style="color:var(--primary); font-size:1rem; margin-bottom:1rem;">📋 Assign Task to <?= htmlspecialchars($row['name']) ?></h4>
                  <form method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="worker_id" value="<?= $wid ?>">
                    <div class="form-row">
                      <div class="form-group">
                        <label class="form-label">Task Description</label>
                        <input type="text" name="task" class="form-control" placeholder="e.g. Lay concrete on Block B" required>
                      </div>
                      <div class="form-group">
                        <label class="form-label">Site</label>
                        <select name="site_id" class="form-select form-control" required>
                          <option value="">— Select Site —</option>
                          <?php foreach ($sites_arr as $s): ?>
                          <option value="<?= (int)$s['id'] ?>"><?= htmlspecialchars($s['site_name']) ?></option>
                          <?php endforeach; ?>
                        </select>
                      </div>
                      <div class="form-group">
                        <label class="form-label">Due Date</label>
                        <input type="date" name="due_date" class="form-control">
                      </div>
                      <div class="form-group" style="display:flex; align-items:end;">
                        <button type="submit" name="assign" class="btn btn-primary">
                          <i class="fas fa-save"></i> Save
                        </button>
                      </div>
                    </div>
                  </form>
                </div>
              </td>
            </tr>
          </td>
        </tr>
        <?php endwhile; endif; ?>

        <?php if (!$has): ?>
        <tr>
          <td colspan="7">
            <div class="empty-state">
              <div class="empty-icon">👷</div>
              <div class="empty-title">No Workers Yet</div>
              <div class="empty-subtitle">Register your first worker to get started.</div>
              <a href="add_worker.php" class="btn btn-primary mt-3">Add Worker</a>
            </div>
          </td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
  function toggleAssign(id) {
    const row = document.getElementById('assign-' + id);
    const btn = document.getElementById('btn-' + id);
    const isOpen = row.style.display === 'table-row';

    // Close all other rows
    document.querySelectorAll('tr[id^="assign-"]').forEach(r => r.style.display = 'none');
    document.querySelectorAll('button[id^="btn-"]').forEach(b => {
      b.innerHTML = b.innerHTML.replace('✔ Close', 'Assign');
    });

    if (!isOpen) {
      row.style.display = 'table-row';
      btn.innerHTML = '<i class="fas fa-times"></i> Close';
    }
  }
</script>

<?php
$page_content = ob_get_clean();
require_once __DIR__ . '/../includes/header.php';