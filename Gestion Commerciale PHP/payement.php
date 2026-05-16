<?php
$pdo = new PDO("mysql:host=localhost;dbname=gestion_de_vente_vin", "root", "");

// Requête SQL pour récupérer les informations de facture avec le nom du client
$sqlFactures = "SELECT f.idf AS idf, c.nomc AS nomc, f.montant_total
               FROM facture f
               INNER JOIN commande cmd ON f.idc = cmd.idc
               INNER JOIN client c ON cmd.idcl = c.id";

$stmtFactures = $pdo->query($sqlFactures);

// Initialiser un tableau pour stocker les données des factures
$factures = $stmtFactures->fetchAll(PDO::FETCH_ASSOC);

// Traitement de la recherche
$facturesFiltrées = $factures;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['recherche'])) {
    $recherche = $_POST['recherche'];
    $facturesFiltrées = array_filter($factures, function ($facture) use ($recherche) {
        return stripos($facture['idf'], $recherche) !== false
            || stripos($facture['nomc'], $recherche) !== false
            || stripos($facture['montant_total'], $recherche) !== false;
    });
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['idf']) && isset($_POST['montant_payer'])) {
    $idf = $_POST['idf'];
    $montant_payer = $_POST['montant_payer'];

    // Requête pour obtenir le montant total de la facture sélectionnée
    $sqlMontantTotal = "SELECT montant_total FROM facture WHERE idf = :idf";
    $stmtMontantTotal = $pdo->prepare($sqlMontantTotal);
    $stmtMontantTotal->bindParam(':idf', $idf);
    $stmtMontantTotal->execute();
    $montant_total = $stmtMontantTotal->fetchColumn();

    // Calcul du rest_payer
    $rest_payer = $montant_total - $montant_payer;

    if ($rest_payer < 0) {
        // Message d'erreur si montant_payer > montant_total
        echo "Erreur : Montant payer ne peut pas être supérieur au montant total de la facture.";
    } else {
        // Requête d'insertion dans la table "payement"
        $datepayement = date("Y-m-d"); // Date du paiement
        $sqlInsertPayement = "INSERT INTO payement (idfacture, montant_payer, rest_payer, datepayement) VALUES (:idf, :montant_payer, :rest_payer, :datepayement)";
        $stmtInsertPayement = $pdo->prepare($sqlInsertPayement);
        $stmtInsertPayement->bindParam(':idf', $idf);
        $stmtInsertPayement->bindParam(':montant_payer', $montant_payer);
        $stmtInsertPayement->bindParam(':rest_payer', $rest_payer);
        $stmtInsertPayement->bindParam(':datepayement', $datepayement);
        $stmtInsertPayement->execute();

        // Mise à jour du montant_total dans la table "facture"
        $sqlUpdateFacture = "UPDATE facture SET montant_total = :rest_payer WHERE idf = :idf";
        $stmtUpdateFacture = $pdo->prepare($sqlUpdateFacture);
        $stmtUpdateFacture->bindParam(':rest_payer', $rest_payer);
        $stmtUpdateFacture->bindParam(':idf', $idf);
        $stmtUpdateFacture->execute();

        // Message de succès
        echo "Paiement enregistré avec succès. Montant restant : " . $rest_payer;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <!-- Vos balises meta et liens CSS ici -->

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <?php include('sidebar.php'); ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php include('navbar.php'); ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 style="font-family: cursive;" class="h2 mb-0 text-gray-800">Gestion de vente</h1>
                    </div>

                    <!-- Content Row -->
                    <div class="row">
                        <div class="col">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="d-inline text-primary">Nouveau paiement</h5>
                                </div>
                                <div class="card-body">
                                    <form action="" method="POST">
                                        <label for="idf">Idfacture</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <select name="idf">
                                                        <option value="">Sélectionnez une facture</option>
                                                        <?php foreach ($facturesFiltrées as $facture) : ?>
                                                            <option value="<?= $facture['idf'] ?>"><?= "Id_facture: " . $facture['idf'] . " - Nom_du_Client: " . $facture['nomc'] . " - Montant_Total: " . $facture['montant_total'] . " AR" ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <label for="montant_payer">Montant à payer</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <span class="fas fa-calendar"></span>
                                                </div>
                                            </div>
                                            <input type="text" class="form-control" name="montant_payer" required placeholder="Entrez le montant à payer...">
                                        </div>
                                        <label for="mode_p">Mode de paiement</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <span class="fas fa-calendar"></span>
                                                </div>
                                            </div>
                                            <select name="mode_p" id="mode_p" class="form-select">
                                                <option value="Payer une part">Payer une part</option>
                                                <option value="Tout payer">Tout payer</option>
                                            </select>
                                        </div>
                                        <label for="datec">Date de paiement</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <span class="fas fa-calendar"></span>
                                                </div>
                                            </div>
                                            <input type="date" class="form-control" name="datec" required placeholder="Entrez la date de paiement...">
                                        </div>
                                        <div class="mb-3">
                                            <button class="btn btn-primary">Ajouter paiement</button>
                                            <a href="commandeliste.php" class="btn btn-danger">Annuler</a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Row -->

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Your Annoyme 2023</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Déconnexion?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Voulez-vous vraiment vous déconnecter?</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Annuler</button>
                    <a class="btn btn-danger" href="login-v2.php">Confirmer</a>
                </div>
            </div>
        </div>
    </div>
    </script>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/chart-area-demo.js"></script>
    <script src="js/demo/chart-pie-demo.js"></script>

</body>

</html>
