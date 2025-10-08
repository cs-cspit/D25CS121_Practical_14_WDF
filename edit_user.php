<?php
include 'db.php';
$id = $_GET['id'];

if (isset($_POST['update'])) {
    $status = $_POST['status'];
    mysqli_query($conn, "UPDATE users SET status='$status' WHERE id=$id");
    header("Location: dashboard.php");
}

$result = mysqli_query($conn, "SELECT * FROM users WHERE id=$id");
$row = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head><title>Edit User</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Edit User Status</h2>
<form method="POST">
Username: <?php echo $row['username']; ?><br><br>
Status:
<select name="status">
<option value="active" <?php if($row['status']=='active') echo 'selected'; ?>>Active</option>
<option value="inactive" <?php if($row['status']=='inactive') echo 'selected'; ?>>Inactive</option>
</select><br><br>
<button name="update">Update</button>
</form>
</body>
</html>
