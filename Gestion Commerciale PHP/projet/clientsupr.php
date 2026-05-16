<?php
include "db.php";
$id = $_GET['id'];
session_start();
$sql = "DELETE FROM client WHERE id = :id ";
$stm = $conn->prepare($sql);
if($stm->execute([':id'=>$id])){
    $_SESSION['message'] = "suppression avec  succès";
    header("location: clientliste.php");
}
?>
