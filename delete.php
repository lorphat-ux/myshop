<?php
// 1. Database connection
$servername = "localhost";
$username = "root";
$password = "0101"; 
$database = "myshop";
$port = 3306;

$connection = new mysqli($servername, $username, $password, $database, $port);
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

// 2. Check if "id" is provided in GET
if (!isset($_GET['id'])) {
    header("location: index.php"); // redirect if no id
    exit;
}

$id = $_GET['id'];

// 3. Prepare DELETE statement
$stmt = $connection->prepare("DELETE FROM clients WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

// 4. Redirect back to index.php after deletion
header("location: index.php");
exit;
?>