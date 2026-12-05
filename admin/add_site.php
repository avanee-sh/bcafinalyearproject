<?php
require_once "../includes/auth.php";
require_once "../config.php";
require_role('admin');

$page_title = "Manage Sites";
$page_subtitle = "Add, edit, and track construction sites";

$success = "";
$error = "";

// Stats
$active = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as c FROM sites WHERE LOWER(TRIM(status))='active'"))['c'];
$halt = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as c FROM sites WHERE LOWER(TRIM(status))='halt'"))['c'];
$completed = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as c FROM sites WHERE LOWER(TRIM(status))='completed'"))['c'];

// ADD SITE
if (isset($_POST['save'])) {
    verify_csrf($_POST['csrf_token'] ?? '');
    $name = trim($_POST['site_name'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $status = $_POST['status'] ?? 'Active';

    if ($name != "" && $location != "") {
        $stmt = $conn->prepare("INSERT INTO sites (site_name, location, status) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $location, $status);
        if ($stmt->execute()) {
            $success = "Site added successfully!";
        } else {
            $error = "Failed to add site.";
        }
        $stmt->close();
    } else {
        $error = "Please fill in all required fields.";
    }
}

// UPDATE SITE
if (isset($_POST['update'])) {
    verify_csrf($_POST['csrf_token'] ?? '');
    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['site_name'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $status = $_POST['status'] ?? 'Active';

    $stmt = $conn->prepare("UPDATE sites SET site_name=?, location=?, status=? WHERE id=?");
    $stmt->bind_param("sssi", $name, $location, $status, $id);
    if ($stmt->execute()) {
        $success = "Site updated successfully!";
    } else {
        $error = "Failed to update site.";
    }
    $stmt->close();
}

// EDIT FETCH
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM sites WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $edit_data = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// DELETE SITE
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM sites WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: add_site.php");
    exit;
}

// FILTER
$filter = $_GET['status'] ?? 'All';

// GET FILTERED SITES
if ($filter == "All") {
    $result = mysqli_query($conn, "SELECT * FROM sites ORDER BY id DESC");
} else {
    $result = mysqli_query($conn, "SELECT * FROM sites WHERE status=? ORDER BY id DESC", [$filter]);
}

ob_start();
?>

<!-- Stats Grid -->
<div class="stats-grid">
  <div class="stat-card fade-in">
    <div class="stat-icon">✅</div>
    <div class="stat-value"><?= $active ?></div>
    <div class="stat-label">Active Sites</div>
  </div>
  <div class="stat-card fade-in" style="animation-delay: 0.1s;">
    <div class="stat-icon">⏸️</div>
    <div class="stat-value"><?= $halt ?></div>
    <div class="stat-label">Halted Sites</div>
  </div>
  <div class="stat-card fade-in" style="animation-delay: 0.2s;">
    <div class="stat-icon">🏁</div>
    <div class="stat-value"><?= $completed ?></div>
    <div class="stat-label">Completed Sites</div>
  </div>
  <div class="stat-card fade-in" style="animation-delay: 0.3s;">
    <div class="stat-icon">📊</div>
    <div class="stat-value"><?= $active + $halt + $completed ?></div>
    <div class="stat-label">Total Sites</div>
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

<div class="row" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">

  <!-- Add/Edit Form -->
  <div class="section">
    <div class="section-header">
      <h2 class="section-title"><?= $edit_data ? 'Edit Site' : 'Add New Site' ?></h2>
    </div>
    <form method="POST">
      <?= csrf_field() ?>
      <?php if ($edit_data): ?>
      <input type="hidden" name="id" value="<?= htmlspecialchars($edit_data['id']) ?>">
      <?php endif; ?>

      <div class="form-group">
        <label class="form-label">Site Name</label>
        <input type="text" name="site_name" class="form-control"
               value="<?= htmlspecialchars($edit_data['site_name'] ?? '') ?>" placeholder="Enter site name" required>
      </div>

      <div class="form-group">
        <label class="form-label">Location</label>
        <input type="text" name="location" class="form-control"
               value="<?= htmlspecialchars($edit_data['location'] ?? '') ?>" placeholder="Enter location" required>
      </div>

      <div class="form-group">
        <label class="form-label">Status</label>
        <select name="status" class="form-select form-control">
          <option value="Active" <?= (($edit_data['status'] ?? '') === 'Active') ? 'selected' : '' ?>>Active</option>
          <option value="Halt" <?= (($edit_data['status'] ?? '') === 'Halt') ? 'selected' : '' ?>>Halt</option>
          <option value="Completed" <?= (($edit_data['status'] ?? '') === 'Completed') ? 'selected' : '' ?>>Completed</option>
        </select>
      </div>

      <div style="display:flex; gap:0.75rem;">
        <button type="submit" name="<?= $edit_data ? 'update' : 'save' ?>" class="btn btn-primary">
          <?= $edit_data ? 'Update Site' : 'Add Site' ?>
        </button>
        <?php if ($edit_data): ?>
        <a href="add_site.php" class="btn btn-secondary">Cancel</a>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <!-- Filters -->
  <div class="section">
    <div class="section-header">
      <h2 class="section-title">Filter Sites</h2>
    </div>
    <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
      <a href="?status=All" class="btn btn-outline btn-sm <?= $filter === 'All' ? 'btn-primary' : '' ?>">All</a>
      <a href="?status=Active" class="btn btn-outline btn-sm <?= $filter === 'Active' ? 'btn-primary' : '' ?>">Active</a>
      <a href="?status=Halt" class="btn btn-outline btn-sm <?= $filter === 'Halt' ? 'btn-primary' : '' ?>">Halt</a>
      <a href="?status=Completed" class="btn btn-outline btn-sm <?= $filter === 'Completed' ? 'btn-primary' : '' ?>">Completed</a>
    </div>
  </div>

</div>

<!-- Sites Table -->
<div class="section">
  <div class="section-header">
    <h2 class="section-title"><?= $filter ?> Sites</h2>
  </div>

  <?php if ($result && mysqli_num_rows($result) > 0): ?>
  <div class="table-wrapper">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Site Name</th>
          <th>Location</th>
          <th>Status</th>
          <th class="text-right" style="width:160px;">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
          <td>#<?= (int)$row['id'] ?></td>
          <td><?= htmlspecialchars($row['site_name']) ?></td>
          <td><?= htmlspecialchars($row['location']) ?></td>
          <td>
            <?php
            $status = strtolower($row['status']);
            $badgeClass = 'badge-slate';
            if ($status === 'active') $badgeClass = 'badge-success';
            elseif ($status === 'halt') $badgeClass = 'badge-error';
            elseif ($status === 'completed') $badgeClass = 'badge-info';
            ?>
            <span class="badge <?= $badgeClass ?>"><?= ucfirst($row['status']) ?></span>
          </td>
          <td>
            <div style="display:flex; gap:0.5rem;">
              <a href="?edit=<?= (int)$row['id'] ?>" class="btn btn-outline btn-sm">
                <i class="fas fa-edit"></i>
              </a>
              <a href="?delete=<?= (int)$row['id'] ?>" class="btn btn-danger btn-sm"
                 onclick="return confirm('Delete this site? This cannot be undone.')">
                <i class="fas fa-trash"></i>
              </a>
            </div>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
  <?php else: ?>
  <div class="empty-state">
    <div class="empty-icon">📍</div>
    <div class="empty-title">No Sites Found</div>
    <div class="empty-subtitle">No sites match the current filter. Try another filter or add a new site.</div>
  </div>
  <?php endif; ?>
</div>

<style>
  .text-right { text-align: right; }
</style>

<?php
$page_content = ob_get_clean();
require_once __DIR__ . '/../includes/header.php';