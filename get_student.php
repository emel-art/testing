<?php
include 'config.php';

$id = $_GET['id'];

$res = $conn->query("SELECT * FROM students WHERE id=$id");
echo json_encode($res->fetch_assoc());
?>