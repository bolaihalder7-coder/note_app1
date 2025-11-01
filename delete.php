<?php
include 'db.php'; 

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid ID");
}
$id = (int) $_GET['id'];

$sql = "DELETE FROM users WHERE id = $id";
if ($conn->query($sql) === TRUE) {
    header('Location:view.php'); 
    exit;
} else {
    echo "Error deleting record: " . $conn->error;
}

$conn->close();
