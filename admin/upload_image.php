<?php
require_once "../includes/auth.php";
require_once "../config.php";
require_role('admin');

$page_title = "Upload Site Images";
$page_subtitle = "Upload photos of construction sites";

$message = "";
$message_type = "";

if (isset($_POST['up'])) {
    verify_csrf($_POST['csrf_token'] ?? '');

    $site_id = (int)($_POST['site_id'] ?? 0);
    if ($site_id === 0 || !isset($_FILES['img']) || $_FILES['img']['error'] !== UPLOAD_ERR_OK) {
        $message = "Please select a site and a valid image.";
        $message_type = "error";
    } else {
        $file = $_FILES['img'];
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            $message = "Invalid file type. Only JPG, PNG, GIF, and WebP are allowed.";
            $message_type = "error";
        } elseif ($file['size'] > 5 * 1024 * 1024) {
            $message = "File too large. Maximum size is 5MB.";
            $message_type = "error";
        } else {
            $upload_dir = __DIR__ . '/../uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            $filename = uniqid('site_', true) . '.' . $ext;
            $destination = $upload_dir . $filename;

            if (move_uploaded_file($file['tmp_name'], $destination)) {
                $stmt = $conn->prepare("INSERT INTO site_images (site_id, image) VALUES (?, ?)");
                $stmt->bind_param("is", $site_id, $filename);
                $stmt->execute();
                $stmt->close();
                $message = "Image uploaded successfully!";
                $message_type = "success";
            } else {
                $message = "Failed to upload image.";
                $message_type = "error";
            }
        }
    }
}

// Fetch sites
$sites = mysqli_query($conn, "SELECT * FROM sites ORDER BY site_name ASC");

// Fetch existing images for display
$images = [];
$img_result = mysqli_query($conn, "SELECT si.*, s.site_name FROM site_images si JOIN sites s ON si.site_id = s.id ORDER BY si.id DESC");
while ($row = mysqli_fetch_assoc($img_result)) {
    $images[] = $row;
}

ob_start();
?>

<div class="section-header">
  <div>
    <h2 class="section-title">Upload Site Images</h2>
    <p class="section-subtitle">Upload photos to document construction progress</p>
  </div>
  <a href="dashboard.php" class="btn btn-secondary">
    <i class="fas fa-arrow-left"></i> Back to Dashboard
  </a>
</div>

<?php if ($message): ?>
<div class="alert alert-<?= $message_type === 'success' ? 'success' : 'error' ?>">
  <i class="fas fa-<?= $message_type === 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
  <?= htmlspecialchars($message) ?>
</div>
<?php endif; ?>

<div class="row" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 2rem;">

  <!-- Upload Form -->
  <div class="section">
    <div class="section-header">
      <h2 class="section-title">Upload New Image</h2>
    </div>
    <form method="POST" enctype="multipart/form-data">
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
        <label class="form-label">Choose Image</label>
        <input type="file" name="img" accept="image/*" class="form-control" required>
        <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.375rem;">
          Allowed: JPG, PNG, GIF, WebP • Max 5MB
        </p>
      </div>

      <button type="submit" name="up" class="btn btn-primary w-full">
        <i class="fas fa-upload"></i> Upload Image
      </button>
    </form>
  </div>

  <!-- Image Gallery -->
  <div class="section">
    <div class="section-header">
      <h2 class="section-title">Uploaded Images</h2>
    </div>

    <?php if (count($images) > 0): ?>
    <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap:1rem;">
      <?php foreach ($images as $img): ?>
      <div class="card" style="padding:0.5rem; text-align:center;">
        <img src="../uploads/<?= htmlspecialchars($img['image']) ?>" alt="Site Image" style="width:100%; height:140px; object-fit:cover; border-radius:var(--radius-md); margin-bottom:0.5rem;">
        <div style="font-size:0.75rem; color:var(--text-muted);"><?= htmlspecialchars($img['site_name']) ?></div>
        <div style="font-size:0.75rem; color:var(--text-muted);"><?= date('M d, Y', strtotime($img['id'] ? 'now' : 'now')) ?></div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="empty-state">
      <div class="empty-icon">📷</div>
      <div class="empty-title">No Images Yet</div>
      <div class="empty-subtitle">Upload your first site image to get started.</div>
    </div>
    <?php endif; ?>
  </div>

</div>

<?php
$page_content = ob_get_clean();
require_once __DIR__ . '/../includes/header.php';