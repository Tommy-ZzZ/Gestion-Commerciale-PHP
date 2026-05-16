<?php
include('db.php');

$sqlTotalClients = "SELECT COUNT(*) AS total_clients FROM client";
$statementTotalClients = $conn->prepare($sqlTotalClients);
$statementTotalClients->execute();
$totalClients = $statementTotalClients->fetch(PDO::FETCH_OBJ);
$totalClientsCount = $totalClients->total_clients;
if ($totalClientsCount <= 0) {
    $totalClientsCount = 0;
}


$sqlTotalIdc = "SELECT COUNT(DISTINCT c.idc) AS total_idc FROM commande c
               INNER JOIN ligne l ON c.idc = l.idc
               LEFT JOIN facture f ON c.idc = f.idc  WHERE f.idc IS NULL";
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
<?php
try {
 
    $sqlPaid = "SELECT COUNT(*) AS paid_count FROM facture WHERE restp = 0";
    $stmtPaid = $conn->prepare($sqlPaid);
    $stmtPaid->execute();
    $paidResult = $stmtPaid->fetch(PDO::FETCH_ASSOC);
    $countPaid = $paidResult['paid_count'];

    
    $sqlUnpaid = "SELECT COUNT(*) AS unpaid_count FROM facture WHERE restp > 0";
    $stmtUnpaid = $conn->prepare($sqlUnpaid);
    $stmtUnpaid->execute();
    $unpaidResult = $stmtUnpaid->fetch(PDO::FETCH_ASSOC);
    $countUnpaid = $unpaidResult['unpaid_count'];
} catch (PDOException $e) {
    echo "Erreur de connexion à la base de données : " . $e->getMessage();
}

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
    <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="../css/sb-admin-2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <style>
         .image-bg {
            background-image: url('../img/degustation-vins.png');
            
            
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
                                            <i class="text-primary fas fa-users fa-2x"></i>
                                        </div>
                                    </div>
                                    <div class="col col-stats ml-3 ml-sm-0">
                                        <div class="numbers">
                                            <h4 class="card-category text-primary">Total des clients</h4>
                                            <h5 class="card-title"><?= $totalClientsCount; ?></h5>
                                            <a href="clientliste.php">Voir...</a>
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
                                            <i class="fas fa-shopping-cart fa-2x text-primary"></i>
                                        </div>
                                    </div>
                                    <div class="col col-stats ml-3 ml-sm-0">
                                        <div class="numbers">
                                            <h4 class="card-category text-primary">Commande non facture</h4>
                                            <h5 class="card-title"><?= $totalIdc; ?></h5>
                                            <a href="commandenonfacture.php">Voir...</a>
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
                                            <i class="fas fa-fw fa-file-invoice fa-2x text-primary"></i>
                                        </div>
                                    </div>
                                    <div class="col col-stats ml-3 ml-sm-0">
                                        <div class="numbers">
                                            <h4 class="card-category text-primary">Factures payées</h4>
                                            <h5 class="card-title">
                                            <?php echo $countPaid; ?>
                                            </h5>
                                            <a href="facture_payer.php">Voir...</a>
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
                                            <i class="fas fa-fw fa-file-invoice fa-2x text-primary"></i>
                                        </div>
                                    </div>
                                    <div class="col col-stats ml-3 ml-sm-0">
                                        <div class="numbers">
                                            <h4 class="card-category text-primary">Facture non payée</h4>
                                            <h5 class="card-title">
                                            <?php echo $countUnpaid; ?>
                                            </h5>
                                            <a href="facture_npayer.php">Voir..</a>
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
  
     <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../bootstrap/js/bootstrap.min.js"></script>
    <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="..js/sb-admin-2.min.js"></script>
    <script src="../vendor/chart.js/Chart.js"></script>
</body>
</html>
