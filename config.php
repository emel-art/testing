<?php
$conn = new mysqli("localhost", "root", "", "rbemnhs_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>