<?php
require('../fpdf186/fpdf.php');


$serveur = "localhost";
$utilisateur = "root";
$mot_de_passe = "";
$base_de_donnees = "gestion_de_vente_vin";

$connexion = new mysqli($serveur, $utilisateur, $mot_de_passe, $base_de_donnees);

if ($connexion->connect_error) {
    die("Erreur de connexion à la base de données : " . $connexion->connect_error);
}


$id = $_GET['idf'];

$sql = "SELECT f.idf, f.idc, c.nomc AS nom_client, c.adresse AS adresse_client,
        f.datef, lc.quantite, p.nom,
        CASE
            WHEN lc.quantite < 10 THEN p.prix_gros
            WHEN lc.quantite >= 10 AND lc.quantite < 20 THEN p.prix_detaillant
            ELSE p.prix_gros
        END AS prix
        FROM facture f
        INNER JOIN commande cmd ON f.idc = cmd.idc
        INNER JOIN client c ON cmd.idcl = c.id
        INNER JOIN ligne lc ON f.idc = lc.idc
        INNER JOIN produit p ON lc.idp = p.idp
        WHERE f.idf = '$id' ";

$resultat = $connexion->query($sql);

if ($resultat->num_rows > 0) {
   
    $pdf = new FPDF();
    $pdf->AddPage();

 
    $pdf->SetFont('Arial', 'B', 16); // Augmentation de la taille de la police
    $pdf->Cell(0, 10, utf8_decode('LAZAN\'I BETSILEO'), 0, 1);
    
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(0, 10, utf8_decode('ISAHA FIANARANTSOA'), 0, 1);
    //$pdf->Cell(0, 10, utf8_decode('Email de l\'entreprise'), 0, 1);
    //$pdf->Cell(0, 10, utf8_decode('Adresse de l\'entreprise'), 0, 1);
    //$pdf->Cell(0, 10, utf8_decode('Boite postale'), 0, 1);
    //$pdf->Cell(0, 10, utf8_decode('Numéro de compte bancaire'), 0, 1);
    //$pdf->Cell(0, 10, utf8_decode('Nom de la page Facebook'), 0, 1);

   
    $pdf->SetX(-50);
    $pdf->Cell(0, 10, 'Date de Facture: ' . date("Y-m-d"), 0, 1, 'R');
    $pdf->SetX(-50);
    $pdf->Cell(0, 10, 'ID Facture: ' . $id, 0, 1, 'R');

    
    $row = $resultat->fetch_assoc();
    $pdf->Cell(0, 10, utf8_decode('Nom du client: ' . $row["nom_client"]), 0, 1);
    $pdf->Cell(0, 10, utf8_decode('Adresse du client: ' . $row["adresse_client"]), 0, 1);


    $pdf->Cell(0, 10, '', 0, 1);


    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(95, 10, utf8_decode('Nom du produit'), 1, 0);
    $pdf->Cell(25, 10, utf8_decode('Quantité'), 1, 0);
    $pdf->Cell(35, 10, utf8_decode('Prix du produit'), 1, 0);
    $pdf->Cell(35, 10, utf8_decode('Montant total'), 1, 1);

    $totalMontant = 0; 

    do {
        $montantTotal = $row["quantite"] * $row["prix"];
        $pdf->SetFont('Arial', '', 12);
        $pdf->Cell(95, 10, utf8_decode($row["nom"]), 1, 0);
        $pdf->Cell(25, 10, utf8_decode($row["quantite"]), 1, 0);
        $pdf->Cell(35, 10, utf8_decode($row["prix"]), 1, 0);
        $pdf->Cell(35, 10, utf8_decode($montantTotal), 1, 1);
        $totalMontant += $montantTotal; 
    } while ($row = $resultat->fetch_assoc());

  
    $pdf->Cell(0, 10, '', 0, 1);

 
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(155, 10, utf8_decode('Total'), 1, 0);
    $pdf->Cell(35, 10, utf8_decode($totalMontant . '  Ar'), 1, 1);

  
    $pdf->Output('facture.pdf', 'D');
} else {
    echo "Aucun résultat trouvé.";
}
?>
