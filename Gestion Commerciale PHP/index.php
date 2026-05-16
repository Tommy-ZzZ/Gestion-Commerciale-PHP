<?php
include('db.php');

$sqlTotal = "SELECT SUM(restp) AS total_montant FROM facture";
$statementTotal = $conn->prepare($sqlTotal);
$statementTotal->execute();
$totalMontant = $statementTotal->fetch(PDO::FETCH_OBJ);

$sqlTotal1 = "SELECT SUM(montant_payer) AS total_montant_payer FROM payement";
$statementTotal1 = $conn->prepare($sqlTotal1);
$statementTotal1->execute();
$totalMontantPayer = $statementTotal1->fetch(PDO::FETCH_OBJ);

$sqlTotalClients = "SELECT COUNT(*) AS total_clients FROM client";
$statementTotalClients = $conn->prepare($sqlTotalClients);
$statementTotalClients->execute();
$totalClients = $statementTotalClients->fetch(PDO::FETCH_OBJ);
$totalClientsCount = $totalClients->total_clients;
if ($totalClientsCount <= 0) {
    $totalClientsCount = 0;
}

$sqlTotalIdc = "SELECT COUNT(DISTINCT c.idc) AS total_idc FROM commande c
               INNER JOIN ligne l ON c.idc = l.idc";
$statementTotalIdc = $conn->prepare($sqlTotalIdc);
$statementTotalIdc->execute();
$totalIdc = $statementTotalIdc->fetch(PDO::FETCH_OBJ);
$totalIdc = $totalIdc->total_idc > 0 ? $totalIdc->total_idc : 0;

$serveur = "localhost";
$utilisateur = "root";
$mot_de_passe = "";
$base_de_donnees = "gestion_de_vente_vin";

$connexion = new mysqli($serveur, $utilisateur, $mot_de_passe, $base_de_donnees);

if ($connexion->connect_error) {
    die("Erreur de connexion à la base de données : " . $connexion->connect_error);
}

$sqlClients = "SELECT c.id AS id_client, c.nomc AS nom_client, COUNT(lc.idc) AS nombre_commandes
        FROM client c
        INNER JOIN commande cmd ON c.id = cmd.idcl
        INNER JOIN ligne lc ON cmd.idc = lc.idc
        GROUP BY c.id, c.nomc
        ORDER BY nombre_commandes DESC
        LIMIT 400";

$resultatClients = $connexion->query($sqlClients);

$clients = [];
$commandes = [];

if ($resultatClients->num_rows > 0) {
    while ($row = $resultatClients->fetch_assoc()) {
        $clients[] = $row["nom_client"] . " (ID: " . $row["id_client"] . ")";
        $commandes[] = $row["nombre_commandes"];
    }
}

$sqlProduits = "SELECT p.idp, p.nom AS nom_produit, COUNT(lc.idp) AS nombre_occurrences
        FROM ligne lc
        INNER JOIN produit p ON lc.idp = p.idp
        GROUP BY p.idp, p.nom
        ORDER BY nombre_occurrences DESC
        LIMIT 400";

$resultatProduits = $connexion->query($sqlProduits);

$produits = [];
$occurrences = [];

if ($resultatProduits->num_rows > 0) {
    while ($row = $resultatProduits->fetch_assoc()) {
        $produits[] = $row["nom_produit"] . " (ID: " . $row["idp"] . ")";
        $occurrences[] = $row["nombre_occurrences"];
    }
}

$connexion->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Gestion de vente</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <style>
         .image-bg {
            background-image: url('img/degustation-vins.png');
            
            
        }
    </style>
</head>
<body id="page-top">
    <div id="wrapper">
        <?php include('sidebar.php'); ?>
        <div id="content-wrapper" class="d-flex flex-column">
            <?php include('navbar.php'); ?>
            <div class="container-fluid image-bg">
                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <h1 style="font-family: cursive;" class="h3 mb-0 text-gray-800">Gestion de vente</h1>
                </div>
                <div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2 text-center">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-primary bubble-shadow-small">
                            <i class="text-primary fas fa-users fa-3x"></i>
                        </div>
                    </div>
                    <div class="col col-stats ml-3 ml-sm-0">
                        <div class="numbers">
                            <h4 class="card-category text-primary">Total des clients</h4>
                            <h5 class="card-title"><?= $totalClientsCount; ?></h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2 text-center">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-primary bubble-shadow-small">
                            <i class="fas fa-shopping-cart fa-3x text-primary"></i>
                        </div>
                    </div>
                    <div class="col col-stats ml-3 ml-sm-0">
                        <div class="numbers">
                            <h4 class="card-category text-primary">Total de commande</h4>
                            <h5 class="card-title"><?= $totalIdc; ?></h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2 text-center">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-primary bubble-shadow-small">
                            <i class="fas fa-money-bill-wave fa-3x text-primary"></i>
                        </div>
                    </div>
                    <div class="col col-stats ml-3 ml-sm-0">
                        <div class="numbers">
                            <h4 class="card-category text-primary">Factures payées</h4>
                            <h5 class="card-title">
                                <?php
                                if ($totalMontantPayer->total_montant_payer <= 0) {
                                    echo "00.00";
                                } else {
                                    echo number_format($totalMontantPayer->total_montant_payer, 2) . " Ar";
                                }
                                ?>
                            </h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2 text-center">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-primary bubble-shadow-small">
                            <i class="fas fa-money-bill-wave fa-3x text-primary"></i>
                        </div>
                    </div>
                    <div class="col col-stats ml-3 ml-sm-0">
                        <div class="numbers">
                            <h4 class="card-category text-primary">Facture non payée</h4>
                            <h5 class="card-title">
                                <?php
                                if ($totalMontant->total_montant <= 0) {
                                    echo "00.00";
                                } else {
                                    echo number_format($totalMontant->total_montant, 2) . " Ar";
                                }
                                ?>
                            </h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

                <div class="row">
                    <div class="col-xl-6">
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-chart-bar me-1"></i>
                                Le nombre de commandes effectuées par ce client 
                            </div>
                            <div class="card-body"><canvas id="clientsAssociesChart" width="100%" height="40"></canvas></div>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-chart-area me-1"></i>
                                Le produit le plus commandé
                            </div>
                            <div class="card-body"><canvas id="produitsAssociesChart" width="100%" height="40"></canvas></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Deconnexion?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Voulez-vous vraiment deconect </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Annuler</button>
                    <a class="btn btn-danger" href="login-v2.php">Confirmer</a>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
      
            var produits = <?= json_encode($produits) ?>;
            var occurrences = <?= json_encode($occurrences) ?>;
            
            var ctxProduits = document.getElementById('produitsAssociesChart').getContext('2d');
            var chartProduits = new Chart(ctxProduits, {
                type: 'bar',  
                data: {
                    labels: produits,
                    datasets: [{
                        label: 'Nombre d\'occurrences',
                        data: occurrences,
                        backgroundColor: 'rgba(75, 192, 192, 0.6)',
                        borderWidth: 1
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

         
            var clients = <?= json_encode($clients) ?>;
            var commandes = <?= json_encode($commandes) ?>;
            
            var ctxClients = document.getElementById('clientsAssociesChart').getContext('2d');
            var chartClients = new Chart(ctxClients, {
                type: 'bar',
                data: {
                    labels: clients,
                    datasets: [{
                        label: 'Nombre de commandes',
                        data: commandes,
                        backgroundColor: 'rgba(75, 192, 192, 0.6)',
                        borderWidth: 1
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        });
    </script>
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>
    <script src="js/demo/chart-area-demo.js"></script>
    <script src="js/demo/chart-pie-demo.js"></script>
    <script src="vendor/chart.js/Chart.js"></script>
</body>
</html>
