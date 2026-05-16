<?php
session_start(); 
include('db.php');
$message = "";

if (isset($_POST['id']) && isset($_POST['cat']) && isset($_POST['nom']) && isset($_POST['tel']) && isset($_POST['email']) && isset($_POST['add'])) {
    $id = $_POST['id'];
    $cat = $_POST['cat'];
    $nom = $_POST['nom'];
    $tel = $_POST['tel'];
    $email = $_POST['email'];
    $add = $_POST['add'];
    
    
    $sql1 = "SELECT * FROM client WHERE id = :id";
    $statement = $conn->prepare($sql1);
    $statement->execute([':id' => $id]);

    if ($statement->rowCount() > 0) {
        $message = '<div class="alert alert-warning" role="alert">ID client existe déjà dans la table client.</div>';
        echo '<script>
            setTimeout(function() {
                document.querySelector(".alert-warning").style.display = "none";
            }, 3000);
        </script>';
    } else {
        $sql = "INSERT INTO client(id, cat, nomc, tel, email, adresse) VALUES (:id, :cat, :nom, :tel, :email, :adresse)";
        $stm = $conn->prepare($sql);

        if ($stm->execute([':id' => $id, ':cat' => $cat, ':nom' => $nom, ':tel' => $tel, ':email' => $email, ':adresse' => $add])) {
            $_SESSION['message'] = "Ajouté avec succès";
            header("location: clientliste.php");
        }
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
    <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="../css/sb-admin-2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">


</head>

<body id="page-top" >

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
       <?php include('sidebar.php') ;?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column ">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php include('navbar.php') ;?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid ">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 style="font-family: cursive;" class="h2 mb-0 text-gray-800">Gestion de vente</h1>
                    </div>

                    <!-- Content Row -->
                    <div class="row">
                        <div class="col">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="d-inline">Nouveau client</h5>
                               </div>  
                <div class="card-body">
                    <?php echo $message; ?>
                    <form action="" method="POST">
                       <div class="input-group mb-3">
                          <div class="input-group-append">
                              <div class="input-group-text">
                                <span class="fas fa-id-card"></span>
                              </div>
                            </div>
                            <input type="text" class="form-control" name="id" required placeholder="Entrez votre  idclient...">
                        </div>
                        <div class="input-group mb-3">
                             <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-redo"></span>
                                </div>
                             </div>
                            <select name="cat" id="" class="form-select"  required>
                                <option value="#">Séléctioner un catégorie</option>
                                <option value="Grossiste">Grossiste</option>
                                <option value="Detaillant">Detaillant</option>
                                <option value="Consomateurs">Consomateurs</option>
                            </select>
                        </div>
                        <div class="input-group mb-3">
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-user"></span>
                                </div>
                            </div>
                            
                            <input type="text" class="form-control" name="nom" required placeholder="Entrez votre nom et prénoms">
                        </div>
                        <div class="input-group  mb-3">
                           <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-phone"></span>
                                </div>
                            </div>
                            <input type="text" class="form-control" name="tel" required placeholder="Entrez votre numéro téléphone">
                        </div>
                        <div class="input-group mb-3">
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-envelope"></span>
                                </div>
                            </div>
                            <input type="text" class="form-control" name="email" required placeholder="Entrez votre adresse email..">
                        </div>
                        <div class="input-group mb-3">
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-map-marker"></span>
                                </div>
                            </div>
                            <input type="text" class="form-control" name="add" required placeholder="Entrez votre adresse...">
                        </div>
                        <div class="mb-3">
                            <button class="btn btn-primary">Ajouter</button>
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

    
    <script src="..vendor/jquery/jquery.min.js"></script>
    <script src="..vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="..bootstrap/js/bootstrap.min.js"></script>
    <script src="..vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="..js/sb-admin-2.min.js"></script>

</body>

</html>