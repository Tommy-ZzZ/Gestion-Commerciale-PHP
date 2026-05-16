<?php
include "db.php";
$id = $_GET['idpa'];
session_start();
$sql = "DELETE FROM payement WHERE idpa = :id ";
$stm = $conn->prepare($sql);
if($stm->execute([':id'=>$id])){
    $_SESSION['message'] = "suppression avec  succès";
    header("location: payementliste.php");
}
?>
