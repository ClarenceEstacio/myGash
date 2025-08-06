<?php
session_start();
require_once "dbcon.php";
$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM creds WHERE email = '$email' && password = '$password'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
    if(strpos($email, "@admin") == TRUE){
        $_SESSION['status'] = TRUE;
        Header("Location: ../admin/admin.php");
    } 
}
} else {
    $_SESSION['error'] = "INVALID EMAIL OR PASSWORD";
    Header("Location: ../index.php");
}
$conn->close();

/*

*/
?>