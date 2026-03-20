<?php
include 'config.php';

$total = $conn->query("SELECT * FROM students")->num_rows;
$active = $conn->query("SELECT * FROM students WHERE status='Active'")->num_rows;

echo json_encode([
    "total" => $total,
    "active" => $active,
    "inactive" => $total - $active
]);
?>