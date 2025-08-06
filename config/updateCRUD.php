<?php
session_start();
require_once "dbcon.php";
$id = $_GET['id'];
$type = $_GET['type'];
$price = $_GET['price'];

$sql = "UPDATE mygash SET type = '$type', price='$price' WHERE id='$id'";

if (mysqli_query($conn, $sql)) {
  Header("Location: ../admin/admin.php");
} else {
  echo "Error updating record: " . mysqli_error($conn);
}

mysqli_close($conn);
?>