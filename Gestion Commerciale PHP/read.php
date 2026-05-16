<?php


$conn = new PDO("mysql:host=localhost:3306;dbname=employer", "root", "");


$sql = "SELECT * FROM employer ORDER BY id ASC";
$result = $conn->prepare($sql);
$result->execute([]);
$data = $result->fetchAll();

echo json_encode($data);
