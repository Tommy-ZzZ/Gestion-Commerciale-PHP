<?php include('db.php');?>
<?php
session_start();

if(isset($_POST['id']) &&  isset($_POST['cat']) && isset($_POST['nom'])&& isset($_POST['tel'])&& isset($_POST['email'])&& isset($_POST['add'])){
    $id = $_POST['id'];
    $cat = $_POST['cat'];
    $nom = $_POST['nom'];
    $tel = $_POST['tel'];
    $email = $_POST['email'];
    $add = $_POST['add'];
    $sql = "UPDATE client SET cat= :cat, nomc=:nom, tel=:tel, email=:email, adresse=:adresse WHERE id = :id ";
    $stm = $conn->prepare($sql);
    if($stm->execute([':id'=>$id,':cat'=>$cat,':nom'=>$nom,':tel'=>$tel,':email'=>$email,':adresse'=>$add])){
        $_SESSION['message'] = "Mise a jour avec succès";
        header("location: clientliste.php");
    }
    
}


?>
<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql1 = "SELECT * FROM client WHERE id = :id";
    $statement = $conn->prepare($sql1);
    $statement->execute([':id' => $id]);

    if ($statement->rowCount() > 0) {
        $row = $statement->fetch(PDO::FETCH_ASSOC);
        $id = $row['id'];
        $cat = $row['cat'];
        $nom = $row['nomc'];
        $tel = $row['tel'];
        $email = $row['email'];
        $add = $row['adresse'];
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
                                    <h4 class="d-inline text-primary">Modification client</h4>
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
                            <input type="text" class="form-control" name="id" value="<?php echo  $id ?>"  placeholder="Entrez votre  idclient..." required>
                        </div>
                        <div class="input-group mb-3">
                             <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-user"></span>
                                </div>
                             </div>
                            <select name="cat" id="" class="form-select"  required>
                                <option value="#">Selectioner un catégorie</option>
                                 <option value="Grossiste" <?php if ($cat === 'Grossiste') echo 'selected'; ?>>Grossiste</option>
                                 <option value="Detaillant" <?php if ($cat === 'Detaillant') echo 'selected'; ?>>Detaillant</option>
                                 <option value="Consomateurs" <?php if ($cat === 'Consomateurs') echo 'selected'; ?>>Consomateurs</option>
                            </select>
                        </div>
                        <div class="input-group mb-3">
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-user"></span>
                                </div>
                            </div>
                            
                            <input type="text" class="form-control" name="nom" value="<?php echo  $nom ?>" placeholder="Entrez votre nom et prénoms" required >
                        </div>
                        <div class="input-group  mb-3">
                           <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-phone"></span>
                                </div>
                            </div>
                            <input type="text" class="form-control" name="tel" value="<?php echo  $tel ?>" placeholder="Entrez votre numero téléphone" required >
                        </div>
                        <div class="input-group mb-3">
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-envelope"></span>
                                </div>
                            </div>
                            <input type="text" class="form-control" name="email" value="<?php echo  $email ?>" required placeholder="Entrez votre adresse email..">
                        </div>
                        <div class="input-group mb-3">
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-map-marker"></span>
                                </div>
                            </div>
                            <input type="text" class="form-control" name="add" value="<?php echo  $add ?>" placeholder="Entrez votre adresse..." required >
                        </div>
                        <div class="mb-3">
                            <button class="btn btn-primary">Modifier</button>
                            <a href="clientliste.php" class="btn btn-danger">Annuler</a>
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