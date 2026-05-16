<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// connect database
$conn = new PDO("mysql:host=localhost:3306;dbname=employer", "root", "");

// prepare insert statement
$sql = "INSERT INTO employer (nom, nombrejours, tauxjournaliers) VALUES (:nom, :prenom, :mail)";
$result = $conn->prepare($sql);

// execute the query
$result->execute([
	":nom" => $_POST["anarana"],
	":prenom" => $_POST["fanampini"],
	":mail" => $_POST["mailaka"],
]);

// get the latest record inserted
$sql = "SELECT * FROM employer WHERE id = :id";
$result = $conn->prepare($sql);
$result->execute(array(
    ":id" => $conn->lastInsertId()
));
$data = $result->fetch();

// send the newly inserted record back to AJAX
echo json_encode($data);