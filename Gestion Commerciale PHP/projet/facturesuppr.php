<?php
include "db.php";
$id = $_GET['idf'];
session_start();
$sql = "DELETE FROM facture WHERE idf = :id ";
$stm = $conn->prepare($sql);
if($stm->execute([':id'=>$id])){
    $_SESSION['message'] = "suppression avec  succès";
    header("location: factureliste.php");
}
?>
