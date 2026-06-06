<?php
$conn = new mysqli("localhost", "root", "", "db_valsyntrix");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "✅ Database connected successfully!";
?>