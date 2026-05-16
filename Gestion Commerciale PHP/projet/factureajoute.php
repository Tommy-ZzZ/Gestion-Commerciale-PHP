<?php
session_start();
include('db.php');
$message = "";

if (isset($_POST['idf']) && isset($_POST['id_commande']) && isset($_POST['datef'])) {
    $idf = $_POST['idf'];
    $idc = $_POST['id_commande'];
    $date = $_POST['datef'];
    
    $sql1 = "SELECT * FROM facture WHERE idf = :idf";
    $statement = $conn->prepare($sql1);
    $statement->execute([':idf' => $idf]);

    if ($statement->rowCount() > 0) {
        $message = '<div class="alert alert-warning" role="alert">Idfacture existe déjà.</div>';
        echo '<script>
            setTimeout(function() {
                document.querySelector(".alert-warning").style.display = "none";
            }, 3000);
        </script>';
    } else {
        // Calcul du montant total en utilisant la requête SQL
        $sql = "SELECT SUM(lc.quantite * 
            CASE
                WHEN lc.quantite < 10 THEN p.prix_gros
                WHEN lc.quantite >= 10 AND lc.quantite < 20 THEN p.prix_detaillant
                ELSE p.prix_gros
            END) AS montant_total
            FROM ligne lc
            INNER JOIN produit p ON lc.idp = p.idp
            WHERE lc.idc = :idc";

        $stm = $conn->prepare($sql);
        $stm->bindParam(':idc', $idc, PDO::PARAM_STR);
        $stm->execute();
        $row = $stm->fetch(PDO::FETCH_ASSOC);
        $montantTotal = $row['montant_total'];

        // Insérer la facture dans la base de données
        $sqlInsert = "INSERT INTO facture(idf, idc, datef, montant_total, restp) VALUES (:idf, :idc, :datef, :montant_total, :montant_total)";
        $stmInsert = $conn->prepare($sqlInsert);
        $stmInsert->bindParam(':idf', $idf, PDO::PARAM_STR);
        $stmInsert->bindParam(':idc', $idc, PDO::PARAM_STR);
        $stmInsert->bindParam(':datef', $date, PDO::PARAM_STR);
        $stmInsert->bindParam(':montant_total', $montantTotal, PDO::PARAM_STR);

        if ($stmInsert->execute()) {
            $_SESSION['message'] = "Ajouté avec succès";
            header("location: factureliste.php");
        } else {
            echo "Erreur lors de l'insertion de la facture : " . $stmInsert->errorInfo()[2];
        }
    }
}

?>

<?php
$sqlCommandes = "SELECT DISTINCT c.nomc AS nomc, c.id AS id, lc.idc
                FROM ligne lc
                INNER JOIN commande cmd ON lc.idc = cmd.idc
                INNER JOIN client c ON cmd.idcl = c.id";

$stmtCommandes = $conn->query($sqlCommandes);

$commandes = $stmtCommandes->fetchAll(PDO::FETCH_ASSOC);


$commandesFiltrées = $commandes;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['recherche'])) {
    $recherche = $_POST['recherche'];
    $commandesFiltrées = array_filter($commandes, function ($commande) use ($recherche) {
        return stripos($commande['nomc'], $recherche) !== false || $commande['idc'] == $recherche;
    });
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

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
       <?php include('sidebar.php') ;?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php include('navbar.php') ;?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 style="font-family: cursive;" class="h2 mb-0 text-gray-800 ">Gestion de vente</h1>
                    </div>

                    <!-- Content Row -->
                    <div class="row">
                        <div class="col">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="d-inline text-primary">Nouveau facture</h5>
                                    <?php echo $message; ?>
                               </div>  
                                <div class="card-body">
                                    <form action="" method="POST">
                                    <label for="">Idfacture</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <span class="fas fa-file-invoice"></span>
                                                </div>
                                            </div>
                            
                                            <input type="text" class="form-control" name="idf" placeholder="Entrez votre idfacture..." required >
                                        </div>
                                        <label for="">Idcommande</label>
                                     <div class="input-group mb-3">
                                        <div class="input-group-append">
                                            <div class="input-group-text">
                                            <select name="id_commande" id="commandes">
                                                <?php foreach ($commandesFiltrées as $commande) : ?>
                                                    <option value="<?php echo $commande['idc']; ?>">
                                                        <?php echo $commande['nomc'] . ' - ID: ' . $commande['idc']; ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            </div>
                                            </div>
                                            <input type="text" name="recherche" id="recherche" class="form-control" placeholder="Rechercher par nom de client ou ID de commande" oninput="filterCommandes()">
                                        </div>
                                        <label for="">Date</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <span class="fas fa-calendar"></span>
                                                </div>
                                            </div>
                            
                                            <input type="date" class="form-control" name="datef" required >
                                        </div>
                                        <div class="mb-3">
                                            <button class="btn btn-primary">Ajouter</button>
                                            <a href="factureliste.php" class="btn btn-danger">Annuler</a>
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
    function filterCommandes() {
        var input = document.getElementById('recherche');
        var select = document.getElementById('commandes');
        var commandes = <?php echo json_encode($commandes); ?>;
        var filteredCommandes = commandes.filter(function (commande) {
            return commande.nomc.toLowerCase().includes(input.value.toLowerCase()) || commande.idc == input.value;
        });

        while (select.options.length > 1) {
            select.remove(1);
        }

        var defaultOption = new Option('Sélectionnez une commande', '');
        select.add(defaultOption);

        filteredCommandes.forEach(function (commande) {
            var option = new Option(commande.nomc + ' - ID: ' + commande.idc, commande.idc);
            select.add(option);
        });
    }
</script>

   
    <script src="..vendor/jquery/jquery.min.js"></script>
    <script src="..vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="..bootstrap/js/bootstrap.min.js"></script>
    <script src="..vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="..js/sb-admin-2.min.js"></script>

</body>

</html>