<?php
$conn = new mysqli("localhost", "root", "", "ecommerce");

if ($conn->connect_error) {
    die("ERROR: " . $conn->connect_error);
}

echo "SUCCESS: Database connected!";
?>