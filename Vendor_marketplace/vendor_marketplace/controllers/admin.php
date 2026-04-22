<?php
include("../config/db.php");

echo "<a href='../controllers/approve.php?id=".$row['id']."'>Approve</a>";
$id = $_GET['id'];

$conn->query("UPDATE users SET status='approved' WHERE id=$id");

header("Location: ../views/admin.php");
?>