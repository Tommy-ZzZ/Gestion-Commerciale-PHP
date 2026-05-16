<?php
session_start();
require('db.php');

$sql = "SELECT f.idf, f.idc, f.datef, f.montant_total, lc.quantite, p.nom, c.id AS idclient, c.nomc AS nomclient,
        CASE
            WHEN lc.quantite < 100 THEN p.prix_consom
            WHEN lc.quantite >= 100 AND lc.quantite < 200 THEN p.prix_detaillant
            WHEN lc.quantite >= 200 THEN p.prix_gros
        END AS prix
        FROM facture f
        INNER JOIN ligne lc ON f.idc = lc.idc
        INNER JOIN produit p ON lc.idp = p.idp
        INNER JOIN commande cmd ON f.idc = cmd.idc
        INNER JOIN client c ON cmd.idcl = c.id";

$statement = $conn->prepare($sql);
$statement->execute();
$typep = $statement->fetchAll(PDO::FETCH_OBJ);


$groupedFactures = [];
foreach ($typep as $facture) {
    $idFacture = $facture->idf;
    if (!isset($groupedFactures[$idFacture])) {
        $groupedFactures[$idFacture] = [
            'idf' => $idFacture,
            'idc' => $facture->idc,
            'idclient' => $facture->idclient,
            'nomclient' => $facture->nomclient, 
            'datef' => $facture->datef,
            'montant_total' => $facture->montant_total,
            'details' => [],
        ];
    }

    $groupedFactures[$idFacture]['details'][] = [
        'quantite' => $facture->quantite,
        'nom' => $facture->nom,
        'prix' => $facture->prix,
    ];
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

    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/vendors/simple-datatables/style.css">
</head>

<body id="page-top">
    <div id="wrapper">
        <?php include('sidebar.php'); ?>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <?php include('navbar.php'); ?>
                <div class="container-fluid">
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 style="font-family: cursive;" class="h3 mb-0 text-gray-800">Gestion de vente</h1>
                    </div>
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h4 class="d-inline text-primary">Liste des factures</h4>
                            <a href="factureajoute.php" class="btn btn-primary float-end"><i class="fas fa-fw fa-file-invoice"></i> Nouveau</a><br><br>
                            <?php include('message.php'); ?>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped" id="table1" width="100%" cellspacing="0">
                                    <thead class="table-primary text-center">
                                        <tr>
                                            <th>IdFacture</th>
                                            <th>Idcommande</th>
                                            <th>Idclient</th>
                                            <th>Nom_du_client</th>
                                            <th>Nom_du_Produit</th>
                                            <th>Quantité</th>
                                            <th>Prix_du_Produit</th>
                                            <th>Total</th>
                                            <th>Date_facture</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center">
                                        <?php foreach ($groupedFactures as $facture) : ?>
                                            <tr>
                                                <td><?= $facture['idf'] ?></td>
                                                <td><?= $facture['idc'] ?></td>
                                                <td><?= $facture['idclient'] ?></td>
                                                <td><?= $facture['nomclient'] ?></td>
                                                <td><?= implode('<br>', array_column($facture['details'], 'nom')) ?></td>
                                                <td><?= implode('<br>', array_column($facture['details'], 'quantite')) ?></td>
                                                <td><?= implode('<br>', array_column($facture['details'], 'prix')) ?></td>
                                                <td><?= $facture['montant_total'] ?></td>
                                                <td><?= $facture['datef'] ?></td>
                                                <td>
                                                    <a class="btn btn-info" href="facturemodif.php?idf=<?= $facture['idf']; ?>"><i class="fa fa-edit"></i></a>
                                                    <a class="btn btn-success" href="facturepdf.php?idf=<?= $facture['idf']; ?>"><i class="fas fa-file-pdf"></i></a>
                                                    <a onclick="return confirm('Voulez-vous vraiment supprimer')" class="btn btn-danger" href="facturesuppr.php?idf=<?= $facture['idf']; ?>"><i class="fa fa-trash"></i></a>
                                                    <a class="btn btn-primary" href="payementajoute1.php?idf=<?= $facture['idf']; ?>">Payement</a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Your Annoyme 2023</span>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Deconnexion?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Voulez-vous vraiment vous déconnecter ?</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Annuler</button>
                    <a class="btn btn-danger" href="login-v2.php">Confirmer</a>
                </div>
            </div>
        </div>
    </div>
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendors/simple-datatables/simple-datatables.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <script>
        let table1 = document.querySelector('#table1');
        let dataTable = new simpleDatatables.DataTable(table1);
    </script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="vendor/chart.js/Chart.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>
    <script src="js/demo/chart-area-demo.js"></script>
    <script src="js/demo/chart-pie-demo.js"></script>
</body>
</html>
