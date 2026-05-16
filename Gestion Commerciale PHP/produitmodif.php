
<?php include('db.php');?>

<?php
session_start();

if(isset($_POST['idp']) && isset($_POST['nom']) && isset($_POST['type'])&& isset($_POST['prixg'])&& isset($_POST['prixd'])&& isset($_POST['prixc'])&& isset($_POST['qte'])){
    $idp = $_POST['idp'];
    $nom = $_POST['nom'];
    $type = $_POST['type'];
    $prix_gros = $_POST['prixg'];
    $prixd = $_POST['prixd'];
    $prixc = $_POST['prixc'];
    $qte = $_POST['qte'];
    $sql = "UPDATE produit SET  nom = :nom, type = :type, prix_gros =:prix_gros, prix_detaillant = :prix_detaillant, prix_consom = :prix_consom, quantite = :qte WHERE idp = :idp ";
    $stm = $conn->prepare($sql);
    if($stm->execute([':nom'=>$nom,':type'=>$type,':prix_gros'=>$prix_gros,':prix_detaillant'=>$prixd,':prix_consom'=>$prixc,':qte'=>$qte,':idp'=>$idp])){
        $_SESSION['message'] = "Mise a jour avec succès";
        header("location: produitliste.php");
    }
    
}


?>
<?php
if (isset($_GET['idp'])) {
    $idp = $_GET['idp'];

 
    $sql1 = "SELECT * FROM produit WHERE idp = :id";
    $statement = $conn->prepare($sql1);
    $statement->execute([':id' => $idp]);

    if ($statement->rowCount() > 0) {
     
        $row = $statement->fetch(PDO::FETCH_ASSOC);
        $idp = $row['idp'];
        $nom = $row['nom'];
        $type = $row['type'];
        $prixg = $row['prix_gros'];
        $prixd = $row['prix_detaillant'];
        $prixc = $row['prix_consom'];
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
                        <h1 style="font-family: cursive;" class="h2 mb-0 text-gray-800 text-primary">Gestion de vente</h1>
                    </div>

                    <!-- Content Row -->
                    <div class="row">
                        <div class="col">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="d-inline text-primary">Modification produit</h4>
                                    <?php include('messagee.php');?>
                               </div>  
                <div class="card-body">
                    <form action="" method="POST">
                       <div class="input-group mb-3">
                          <div class="input-group-append">
                              <div class="input-group-text">
                                <span class="fas fa-key"></span>
                              </div>
                            </div>
                            <input type="text" class="form-control" name="idp" value="<?php echo  $idp ?>" required placeholder="Entrez votre idproduit...">
                        </div>
                        <div class="input-group mb-3">
                          <div class="input-group-append">
                              <div class="input-group-text">
                                <span class="fas fa-tag"></span>
                              </div>
                            </div>
                            <input type="text" class="form-control" name="nom" value="<?php echo  $nom ?>" required placeholder="Entrez votre nom du produit...">
                        </div>
                        <div class="input-group mb-3">
                             <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-cubes"></span>
                                </div>
                             </div>
                            <select name="type" id="" class="form-select"  required>
                                <option value="#">Séléctioner un type du produit</option>
                                <option value="Vins normaux" <?php if ($type === 'Vins normaux') echo 'selected'; ?>>Vins normaux</option>
                                <option value="Vin effersvescents" <?php if ($type === 'Vin effersvescents') echo 'selected'; ?>>Vin effersvescents</option>
                                <option value="Vin doux et aromatises"  <?php if ($type === 'Vin doux et aromatises') echo 'selected'; ?>>Vin doux et aromatises</option>
                                <option value="Produits derives"  <?php if ($type === 'Produits derives') echo 'selected'; ?>>Produits derives</option>
                            </select>
                        </div>
                        <div class="input-group mb-3">
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-dollar-sign"></span>
                                </div>
                            </div>
                            
                            <input type="number" class="form-control" name="prixg" value="<?php echo  $prixg ?>"  required placeholder="Entrez votre prix de gros...">
                        </div>
                        <div class="input-group  mb-3">
                           <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-dollar-sign"></span>
                                </div>
                            </div>
                            <input type="number" class="form-control" name="prixd" value="<?php echo  $prixd ?>"  required placeholder="Entrez votre prix détaillant...">
                        </div>
                        <div class="input-group mb-3">
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-dollar-sign"></span>
                                </div>
                            </div>
                            <input type="number" class="form-control" name="prixc" value="<?php echo  $prixc ?>"  required placeholder="Entrez votre prix de consomateur...">
                        </div>
                        <div class="input-group mb-3">
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-box"></span>
                                </div>
                            </div>
                            <input type="number" class="form-control" name="qte" value="<?php echo  $qte ?>"  required placeholder="Entrez votre quantité du produit...">
                        </div>
                        <div class="mb-3">
                            <button class="btn btn-primary">Modifier</button>
                            <a href="produitliste.php" class="btn btn-danger">Annuler</a>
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