<?php
     session_start();
    $servername = "localhost"; 
    $username = "root"; 
    $password = ""; 
    $dbname = "gestion_de_vente_vin"; 


    $conn2 = mysqli_connect($servername, $username, $password, $dbname);

   
    if (!$conn2) {
        die("Échec de la connexion à la base de données : " . mysqli_connect_error());
    }