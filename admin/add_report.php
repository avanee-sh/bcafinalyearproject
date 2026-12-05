<?php
session_start();
include("../config.php");

// --------------------
// SAVE REPORT
// --------------------
if(isset($_POST['save'])){
    $site_id = $_POST['site_id'];
    $date = $_POST['date'];
    $work = $_POST['work_done'];
    $workers = $_POST['workers'];

    $insert = mysqli_query($conn,"INSERT INTO daily_reports(site_id,report_date,work_done,workers_count)
    VALUES('$site_id','$date','$work','$workers')");

    if(!$insert){
        die("Insert Error: " . mysqli_error($conn));
    }

    header("Location: add_report.php?success=1");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Daily Report</title>

<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">

<style>
body { margin:0; font-family:'DM Sans'; background:#f7f4ef; }

header {
  background:#1a1208;
  color:#f5a623;
  padding:15px 30px;
  display:flex;
  justify-content:space-between;
}
.report-filters{
  display:flex;
  gap:10px;
  margin-bottom:20px;
  flex-wrap:wrap;
}

.filter-btn{
  background:#e07b0a;
  color:white;
  padding:10px 16px;
  border-radius:6px;
  text-decoration:none;
  font-weight:500;
}

.filter-btn:hover{
  background:#c86505;
}

.container { padding:40px; }

.form-box {
  max-width:500px;
  margin:auto;
  background:white;
  padding:30px;
  border-radius:12px;
}

h2 { margin-bottom:20px; }

select,input,textarea {
  width:100%;
  padding:12px;
  margin-top:10px;
  border-radius:8px;
  border:1px solid #ddd;
}

button {
  width:100%;
  margin-top:15px;
  padding:12px;
  background:#e07b0a;
  color:white;
  border:none;
  border-radius:8px;
}

.success { color:green; text-align:center; }
</style>
</head>

<body>

<header>
  <div>CBP · DAILY REPORT</div>
  <a href="dashboard.php" style="color:#f5a623;">← Dashboard</a>
</header>

<div class="container">

<div class="form-box">

<h2>Submit Daily Report</h2>

<?php if(isset($_GET['success'])){ ?>
<p class="success">Report Saved Successfully!</p>
<?php } ?>

<form method="POST">

<select name="site_id" required>
<option value="">Select Site</option>

<?php 
$s = mysqli_query($conn,"SELECT * FROM sites");

if(!$s){
    die("Sites Error: " . mysqli_error($conn));
}

while($r = mysqli_fetch_assoc($s)){
echo "<option value='{$r['id']}'>{$r['site_name']}</option>";
}
?>

</select>

<input type="date" name="date" required>

<textarea name="work_done" placeholder="Work Done" required></textarea>

<input type="number" name="workers" placeholder="Number of Workers" required>

<button name="save">Submit Report</button>

</form>

</div>

<hr style="margin:40px 0;">

<h2>Previous Reports</h2>

<table style="width:100%; border-collapse:collapse; background:white;"><hr style="margin:40px 0;">

<h2>Previous Reports</h2>

<div class="report-filters">

<a href="?filter=all" class="filter-btn">
All
</a>

<a href="?filter=today" class="filter-btn">
Today
</a>

<a href="?filter=yesterday" class="filter-btn">
Yesterday
</a>

<a href="?filter=week" class="filter-btn">
This Week
</a>

<a href="?filter=month" class="filter-btn">
This Month
</a>

</div>

<table style="width:100%; border-collapse:collapse; background:white;">

<tr style="background:#1a1208; color:#f5a623;">
    <th style="padding:10px;">Site</th>
    <th>Date</th>
    <th>Work</th>
    <th>Workers</th>
</tr>

<?php

$filter = $_GET['filter'] ?? 'all';

$query = "SELECT dr.*, s.site_name
          FROM daily_reports dr
          JOIN sites s ON dr.site_id = s.id";

if($filter == 'today'){

    $query .= " WHERE dr.report_date = CURDATE()";

}
elseif($filter == 'yesterday'){

    $query .= " WHERE dr.report_date = DATE_SUB(CURDATE(), INTERVAL 1 DAY)";

}
elseif($filter == 'week'){

    $query .= " WHERE YEARWEEK(dr.report_date,1)=YEARWEEK(CURDATE(),1)";

}
elseif($filter == 'month'){

    $query .= " WHERE MONTH(dr.report_date)=MONTH(CURDATE())
                AND YEAR(dr.report_date)=YEAR(CURDATE())";

}

$query .= " ORDER BY dr.report_date DESC";

$result = mysqli_query($conn, $query);

if(!$result){
    die("Query Error: " . mysqli_error($conn));
}

while($row = mysqli_fetch_assoc($result)){
?>

<tr style="border-bottom:1px solid #eee;">

    <td style="padding:10px;">
        <?php echo htmlspecialchars($row['site_name']); ?>
    </td>

    <td style="padding:10px;">
        <?php echo htmlspecialchars($row['report_date']); ?>
    </td>

    <td style="padding:10px;">
        <?php echo htmlspecialchars($row['work_done']); ?>
    </td>

    <td style="padding:10px;">
        <?php echo htmlspecialchars($row['workers_count']); ?>
    </td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>