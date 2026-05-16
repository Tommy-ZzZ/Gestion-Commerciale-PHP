<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "gestion_de_vente_vin";

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        echo "Erreur de connexion : " . $e->getMessage();
    }

    if (isset($_POST['modifier_ligne'])) {
        $id_ligne = $_POST['id_ligne'];
        $nouvelle_quantite = $_POST['nouvelle_quantite'];
        $idc = $_POST['idc'];
        $idp = $_POST['idp'];

      
        if (!is_numeric($nouvelle_quantite)) {
            $message = "La quantité entrée n'est pas un nombre valide.";
        } else {
   
            $query_ligne = $conn->prepare("SELECT quantite FROM ligne WHERE idl = :id_ligne");
            $query_ligne->bindParam(':id_ligne', $id_ligne);
            $query_ligne->execute();
            $row_ligne = $query_ligne->fetch(PDO::FETCH_ASSOC);

            if (!$row_ligne || !is_numeric($row_ligne['quantite'])) {
                $message = "Impossible de récupérer la quantité précédente de la ligne.";
            } else {
                $quantite_precedente = $row_ligne['quantite'];

          
                $query_produit = $conn->prepare("SELECT quantite FROM produit WHERE idp = :id_produit");
                $query_produit->bindParam(':id_produit', $idp);
                $query_produit->execute();
                $row_produit = $query_produit->fetch(PDO::FETCH_ASSOC);

              
                if (!$row_produit || !is_numeric($row_produit['quantite'])) {
                    $message = "Impossible de récupérer la quantité du produit.";
                } else {
                    $quantite_produit = $row_produit['quantite'];

                    if ($nouvelle_quantite >= 0) {
                        $difference_quantite = $nouvelle_quantite - $quantite_precedente;

                        if ($quantite_produit - $difference_quantite >= 0) {
                          
                            $query_maj_ligne = $conn->prepare("UPDATE ligne SET quantite = :nouvelle_quantite WHERE idl = :id_ligne");
                            $query_maj_ligne->bindParam(':nouvelle_quantite', $nouvelle_quantite);
                            $query_maj_ligne->bindParam(':id_ligne', $id_ligne);
                            $query_maj_ligne->execute();

                          
                            $nouvelle_quantite_produit = $quantite_produit - $difference_quantite;
                            $query_maj_quantite_produit = $conn->prepare("UPDATE produit SET quantite = :nouvelle_quantite_produit WHERE idp = :id_produit");
                            $query_maj_quantite_produit->bindParam(':nouvelle_quantite_produit', $nouvelle_quantite_produit);
                            $query_maj_quantite_produit->bindParam(':id_produit', $idp);
                            $query_maj_quantite_produit->execute();

                     
                            $conn = null;

                            
                            $_SESSION['message'] = "Mise a jour avec succès";
                            header("location: lignedecommandeliste.php");
                        } else {
                            $message = "Impossible de modifier la ligne de commande. La nouvelle quantité dépasse la quantité actuelle du produit.";
                        }
                    } else {
                        $message = "La quantité demandée est invalide. Assurez-vous qu'elle n'est pas négative.";
                    }
                }
            }
        }
    }
}
?>

<?php
 include('db.php');
if (isset($_GET['idl'])) {
    $id = $_GET['idl'];

    $sql1 = "SELECT * FROM ligne WHERE idl = :id";
    $statement = $conn->prepare($sql1);
    $statement->execute([':id' => $id]);

    if ($statement->rowCount() > 0) {
        $row = $statement->fetch(PDO::FETCH_ASSOC);
        $idl = $row['idl'];
        $idc = $row['idc'];
        $idp = $row['idp'];
        $qte = $row['quantite'];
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
                                    <h5 class="d-inline text-primary">Modification détail commande</h5>
                                    <?php include('messagee.php');?>
                               </div>  
                                <div class="card-body">
                                    <form action="" method="POST">
                                    <div class="mb-3">
                                            <input type="hidden" name="id_ligne" value="<?php echo $idl?>" class="form-control" required>
                                        </div>
                                     <div class="mb-3">
                                            <input type="hidden" name="idc" value="<?php echo $idc?>" class="form-control" required>
                                        </div>
                                        <div class="mb-3">
                                             <input type="hidden" name="idp" value="<?php echo $idp?>" class="form-control" required>
                                         </div>
                                         <label for="">Quantité</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <span class="fas fa-cubes"></span>
                                                </div>
                                            </div>
                            
                                        <input type="number" name="nouvelle_quantite" value="<?php echo $qte?>" class="form-control"   placeholder="Entrez votre quantite vendu..." required >
                                        </div>
                                        <div class="mb-3">
                                            <button type="sumbit" name="modifier_ligne" class="btn btn-primary">Modifier</button>
                                            <a href="lignedecommandeliste.php" class="btn btn-danger">Annuler</a>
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