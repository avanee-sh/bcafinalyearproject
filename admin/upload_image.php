
<?php include("../config.php"); ?>
<form method="POST" enctype="multipart/form-data">
<select name="site_id">
<?php $s=mysqli_query($conn,"SELECT * FROM sites");
while($r=mysqli_fetch_assoc($s)){
echo "<option value='{$r['id']}'>{$r['site_name']}</option>";
} ?>
</select>
<input type="file" name="img">
<button name="up">Upload</button>
</form>

<?php
if(isset($_POST['up'])){
$name=$_FILES['img']['name'];
$tmp=$_FILES['img']['tmp_name'];
move_uploaded_file($tmp,"../uploads/".$name);
mysqli_query($conn,"INSERT INTO site_images(site_id,image) VALUES('{$_POST['site_id']}','$name')");
echo "Uploaded";
}
?>
