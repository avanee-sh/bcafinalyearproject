<?php
include("../config.php");

$active = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as c FROM sites WHERE LOWER(TRIM(status))='active'"))['c'];

$halt = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as c FROM sites WHERE LOWER(TRIM(status))='halt'"))['c'];

$completed = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as c FROM sites WHERE LOWER(TRIM(status))='completed'"))['c'];

$success = "";

// ADD SITE
if(isset($_POST['save'])){
    $name = $_POST['site_name'];
    $location = $_POST['location'];
    $status = $_POST['status'];

    if($name != "" && $location != ""){
        mysqli_query($conn,"INSERT INTO sites (site_name, location, status) 
        VALUES ('$name','$location','$status')");
        $success = "Site added successfully!";
    }
}

// UPDATE SITE
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $name = $_POST['site_name'];
    $location = $_POST['location'];
    $status = $_POST['status'];

    mysqli_query($conn,"UPDATE sites 
    SET site_name='$name', location='$location', status='$status'
    WHERE id='$id'");

    $success = "Site updated successfully!";
}

// EDIT FETCH
$edit_data = null;

if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM sites WHERE id='$id'"));
}

// FILTER
$filter = $_GET['status'] ?? 'All';

// GET FILTERED SITES
if($filter == "All"){
    $result = mysqli_query($conn,"SELECT * FROM sites");
}else{
    $result = mysqli_query($conn,
    "SELECT * FROM sites WHERE status='$filter'");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Sites</title>

<style>

body{
    font-family:Arial;
    background:#f7f4ef;
    margin:0;
}

header{
    background:#1a1208;
    color:#f5a623;
    padding:15px 30px;
    font-size:20px;
}

.container{
    padding:30px;
}

.card{
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 4px 15px rgba(0,0,0,0.05);
    margin-bottom:30px;
}

input, select{
    width:100%;
    padding:10px;
    margin-top:10px;
    border-radius:6px;
    border:1px solid #ccc;
}

button{
    margin-top:15px;
    padding:10px 20px;
    background:#e07b0a;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
}

button:hover{
    background:#c86505;
}

.success{
    color:green;
    margin-bottom:10px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#1a1208;
    color:#f5a623;
    padding:10px;
}

td{
    padding:10px;
    border-bottom:1px solid #eee;
}

a{
    text-decoration:none;
}

.back-btn{
    background:#e07b0a;
    color:white;
    padding:8px 14px;
    border-radius:6px;
}

.back-btn:hover{
    background:#c86505;
}

.cancel-btn{
    margin-left:10px;
    color:red;
}

.stats{
    display:flex;
    gap:20px;
    margin-bottom:30px;
}

.box{
    flex:1;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 4px 10px rgba(0,0,0,0.05);
    text-align:center;
}

.box h2{
    margin:0;
    font-size:35px;
}

.filters{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}

.filter-btn{
    padding:10px 18px;
    border-radius:6px;
    color:white;
    font-weight:bold;
}

.all-btn{
    background:#333;
}

.active-btn{
    background:green;
}

.halt-btn{
    background:red;
}

.complete-btn{
    background:blue;
}

.status-active{
    color:green;
    font-weight:bold;
}

.status-halt{
    color:red;
    font-weight:bold;
}

.status-completed{
    color:blue;
    font-weight:bold;
}

</style>

</head>

<body>

<header style="display:flex; justify-content:space-between; align-items:center;">
    
    <div>📍 Sites Management</div>

    <a href="dashboard.php" class="back-btn">
        ← Dashboard
    </a>

</header>

<div class="container">

<!-- ADD / EDIT FORM -->

<div class="card">

<h2>
<?php echo $edit_data ? "Edit Site" : "Add Site"; ?>
</h2>

<?php if($success){ ?>
<p class="success"><?php echo $success; ?></p>
<?php } ?>

<form method="POST">

<input type="hidden" name="id"
value="<?php echo $edit_data['id'] ?? ''; ?>">

<input type="text"
name="site_name"
placeholder="Site Name"
value="<?php echo $edit_data['site_name'] ?? ''; ?>"
required>

<input type="text"
name="location"
placeholder="Location"
value="<?php echo $edit_data['location'] ?? ''; ?>"
required>

<select name="status">

<option value="Active"
<?php if(($edit_data['status'] ?? '')=="Active") echo "selected"; ?>>
Active
</option>

<option value="Halt"
<?php if(($edit_data['status'] ?? '')=="Halt") echo "selected"; ?>>
Halt
</option>

<option value="Completed"
<?php if(($edit_data['status'] ?? '')=="Completed") echo "selected"; ?>>
Completed
</option>

</select>

<button name="<?php echo $edit_data ? 'update' : 'save'; ?>">

<?php echo $edit_data ? "Update Site" : "Add Site"; ?>

</button>

<?php if($edit_data){ ?>
<a href="add_site.php" class="cancel-btn">Cancel</a>
<?php } ?>

</form>

</div>

<!-- STATS -->

<div class="stats">

<div class="box">
<h2><?php echo $active; ?></h2>
<p>Active Sites</p>
</div>

<div class="box">
<h2><?php echo $halt; ?></h2>
<p>Halt Sites</p>
</div>

<div class="box">
<h2><?php echo $completed; ?></h2>
<p>Completed Sites</p>
</div>

</div>

<!-- FILTER -->

<div class="card">

<h2>Filter Sites</h2>

<div class="filters">

<a href="?status=All" class="filter-btn all-btn">
All
</a>

<a href="?status=Active" class="filter-btn active-btn">
Active
</a>

<a href="?status=Halt" class="filter-btn halt-btn">
Halt
</a>

<a href="?status=Completed" class="filter-btn complete-btn">
Completed
</a>

</div>

</div>

<!-- TABLE -->

<div class="card">

<h2>
<?php echo $filter; ?> Sites
</h2>

<table>

<tr>
<th>ID</th>
<th>Site Name</th>
<th>Location</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['site_name']; ?></td>

<td><?php echo $row['location']; ?></td>

<td>

<?php
if($row['status']=="Active"){
    echo "<span class='status-active'>Active</span>";
}
elseif($row['status']=="Halt"){
    echo "<span class='status-halt'>Halt</span>";
}
elseif($row['status']=="Completed"){
    echo "<span class='status-completed'>Completed</span>";
}
?>

</td>

<td>
<a href="?edit=<?php echo $row['id']; ?>">
Edit
</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>