<?php

// connect database
$conn = new PDO("mysql:host=localhost:3306;dbname=employer", "root", "");

// update user name and email using his unique ID
$sql = "UPDATE employer SET nom = :nom, nombrejours = :prenom, tauxjournaliers = :mail WHERE id = :id";
$result = $conn->prepare($sql);

$result->execute([
	":nom" => $_POST["anarana"],
	":prenom" => $_POST["fanampini"],
	":mail" => $_POST["mailaka"],
	":id" => $_POST["id"],
]);

// get the updated record
$sql = "SELECT * FROM employer WHERE id = :id";
$result = $conn->prepare($sql);
$result->execute(array(
    ":id" => $_POST["id"]
));
$data = $result->fetch();

// send the updated record back to AJAX
echo json_encode($data);