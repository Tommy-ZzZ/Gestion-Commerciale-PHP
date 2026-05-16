<?php
  $serveur = "localhost";
  $utilisateur = "root";
  $mot_de_passe = "";
  $base_de_donnees = "gestion_de_vente_vin";

  $connexion = new mysqli($serveur, $utilisateur, $mot_de_passe, $base_de_donnees);

  if ($connexion->connect_error) {
      die("Erreur de connexion à la base de données : " . $connexion->connect_error);
  }

?>