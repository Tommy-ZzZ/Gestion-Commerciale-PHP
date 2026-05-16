<?php

// connect database
$conn = new PDO("mysql:host=localhost:3306;dbname=employer", "root", "");

// delete the user from database
$sql = "DELETE FROM employer WHERE id = :id";
$result = $conn->prepare($sql);
$result->execute(array(
    ":id" => $_POST["id"]
));

// send the response back to AJAX
echo "Done";