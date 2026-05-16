<?php
include "db.php";
$id = $_GET['idp'];
session_start();
$sql = "DELETE FROM produit WHERE idp = :id ";
$stm = $conn->prepare($sql);
if($stm->execute([':id'=>$id])){
    $_SESSION['message'] = "suppression avec  succès";
    header("location: produitliste.php");
}
?>
