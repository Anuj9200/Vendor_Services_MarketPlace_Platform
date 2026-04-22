<?php
include("../config/db.php");

$result = $conn->query("SELECT * FROM users WHERE role='vendor' AND status='pending'");

while($row = $result->fetch_assoc()){
    echo $row['name'] . " - " . $row['email'];
    echo "<a href='../controllers/approve.php?id=".$row['id']."'>Approve</a><br><br>";
}
?>