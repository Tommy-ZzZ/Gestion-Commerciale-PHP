<?php
include "db.php";
$id = $_GET['idl'];
session_start();
$sql = "DELETE FROM ligne WHERE idl = :id ";
$stm = $conn->prepare($sql);
if($stm->execute([':id'=>$id])){
    $_SESSION['message'] = "suppression avec  succès";
    header("location: lignedecommandeliste.php");
}
?>
