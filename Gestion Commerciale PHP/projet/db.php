<?php
$dsn = 'mysql:host=localhost;dbname=gestion_de_vente_vin';
$username = 'root';
$password = '';
try {
    $conn = new PDO($dsn, $username, $password);
} catch (PDOException $e) {
  
}
?>