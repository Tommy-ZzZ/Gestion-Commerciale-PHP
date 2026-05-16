<?php
include "db.php";
$id = $_GET['idc'];
session_start();
$sql = "DELETE FROM commande WHERE idc = :id ";
$stm = $conn->prepare($sql);
if($stm->execute([':id'=>$id])){
    $_SESSION['message'] = "suppression avec  succès";
    header("location: commandeliste.php");
}
?>
