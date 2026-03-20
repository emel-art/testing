<?php
include 'config.php';

$id = $_GET['id'];
$conn->query("DELETE FROM students WHERE id=$id");

header("Location: students.php?msg=Student deleted successfully!");
?>