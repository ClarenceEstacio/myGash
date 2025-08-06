<?php
session_start();
require_once "dbcon.php";

// Fetch gas data from the database
$sql = "SELECT id, type, price FROM mygash ORDER BY id DESC LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    // Output JSON response
    header('Content-Type: application/json');
    echo json_encode($row);
} else {
    echo "No data found";
}

$conn->close();
?>