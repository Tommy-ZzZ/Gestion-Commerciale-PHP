<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=gestion_de_vente_vin", "root", "");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['idf']) && isset($_POST['montant_payer'])&& isset($_POST['modep'])&& isset($_POST['datep'])) {
    $idf = $_POST['idf'];
    $montant_payer = $_POST['montant_payer'];
    $modp = $_POST['modep'];
    $datepayement = $_POST['datep'];

    
    $sqlMontantTotal = "SELECT restp FROM facture WHERE idf = :idf";
    $stmtMontantTotal = $pdo->prepare($sqlMontantTotal);
    $stmtMontantTotal->bindParam(':idf', $idf);
    $stmtMontantTotal->execute();
    $montant_total = $stmtMontantTotal->fetchColumn();
    if( $montant_total > 0){
        $rest_payer = $montant_total - $montant_payer;
        if ( $montant_total < $montant_payer) {
         

            $_SESSION['message'] = "Erreur : Votre montant est supérieur au montant total de la facture.";
            header("location: factureliste.php");
        } else {
          
          
            $sqlInsertPayement = "INSERT INTO payement (idf,montant_payer,rest_payer,mode_p,datep) VALUES (:idf, :montant_payer, :rest_payer,:modp, :datepayement)";
            $stmtInsertPayement = $pdo->prepare($sqlInsertPayement);
            $stmtInsertPayement->bindParam(':idf', $idf);
            $stmtInsertPayement->bindParam(':montant_payer', $montant_payer);
            $stmtInsertPayement->bindParam(':rest_payer', $rest_payer);
            $stmtInsertPayement->bindParam(':modp', $modp);
            $stmtInsertPayement->bindParam(':datepayement', $datepayement);
            $stmtInsertPayement->execute();
    
            // Mise à jour du montant_total dans la table "facture"
            $sqlUpdateFacture = "UPDATE facture SET restp = :rest_payer WHERE idf = :idf";
            $stmtUpdateFacture = $pdo->prepare($sqlUpdateFacture);
            $stmtUpdateFacture->bindParam(':rest_payer', $rest_payer);
            $stmtUpdateFacture->bindParam(':idf', $idf);
            $stmtUpdateFacture->execute();
    
            $_SESSION['message'] = "Ajouté avec succès";
            header("location: payementliste.php");
        }
    }else{
        $_SESSION['message'] = "Erreur : Votre montant est supérieur au montant total de la facture.";
        header("location: factureliste.php");
    }
   


    
}
?>
<?php
if (isset($_GET['idf'])) {
    $id = $_GET['idf'];


    $sql1 = "SELECT * FROM facture WHERE idf = :id";
    $statement = $pdo->prepare($sql1);
    $statement->execute([':id' => $id]);

    if ($statement->rowCount() > 0) {
   
        $row = $statement->fetch(PDO::FETCH_ASSOC);
        $idf = $row['idf'];
  
    }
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

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="bootstrap/fontawesome-free/css/all.min.css">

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
                                    <h5 class="d-inline text-primary">Nouveau payement</h5>
                                    <?php  include('messagee.php') ;?>
                                </div>  
                                <div class="card-body">
                                    <form action="" method="POST">
                                       
                                            <input type="hidden" name="idf" value="<?= $idf ?>">
                                         
                                         <label for="">Montant_payer</label>
                                         <div class="input-group mb-3">
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <span class="fas fa-calendar"></span>
                                                </div>
                                            </div>
                            
                                            <input type="text" class="form-control" name="montant_payer" required placeholder="Entrez votre montant_payer...">
                                        </div>
                                        <label for="">Mode payement</label>
                                         <div class="input-group mb-3">
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <span class="fas fa-calendar"></span>
                                                </div>
                                            </div>
                                            <select name="modep" id="" class="form-select">
                                                <option value="Payer une part">Payer une part</option>
                                                <option value="Tout payer">Tout payer</option>
                                            </select>
                                        </div>
                                        <label for="">Date payement</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <span class="fas fa-calendar"></span>
                                                </div>
                                            </div>
                            
                                            <input type="date" class="form-control" name="datep" required placeholder="Entrez votre date...">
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