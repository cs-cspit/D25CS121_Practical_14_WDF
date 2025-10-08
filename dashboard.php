<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    echo "<script>alert('Access Denied!');window.location='login.php';</script>";
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM users");
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="style.css">

<!-- <style>
table, th, td {border: 1px solid black; border-collapse: collapse; padding: 8px;}
</style> -->
</head>
<body>
<h2>Welcome, <?php echo $_SESSION['username']; ?> (Admin)</h2>
<a href="logout.php">Logout</a>
<h3>User List</h3>
<table>
<tr>
<th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Status</th><th>Action</th>
</tr>
<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['username']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['role']; ?></td>
<td><?php echo $row['status']; ?></td>
<td>
<a href="edit_user.php?id=<?php echo $row['id']; ?>">Edit</a> |
<a href="delete_user.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete user?')">Delete</a>
</td>
</tr>
<?php } ?>
</table>
</body>
</html>
