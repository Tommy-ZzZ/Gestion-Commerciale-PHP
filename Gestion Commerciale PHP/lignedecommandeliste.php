<?php

session_start();
require ('db.php');
$sql = "SELECT c.nomc AS nomc_client, c.id AS id, lc.idc, lc.idl,lc.idp, p.nom,lc.idl, lc.quantite
FROM ligne lc
INNER JOIN commande cmd ON lc.idc = cmd.idc
INNER JOIN client c ON cmd.idcl = c.id
INNER JOIN produit p ON lc.idp = p.idp";
$statement = $conn->prepare($sql);
$statement ->execute();
$typep = $statement->fetchAll(PDO::FETCH_OBJ);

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
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/vendors/simple-datatables/style.css">

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <?php include('sidebar.php');?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
               <?php include('navbar.php')?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 style="font-family: cursive;" class="h3 mb-0 text-gray-800">Gestion de vente</h1>
                    </div>
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h4 class="d-inline text-primary">Liste des détails commande</h4>
                            <a href="lignedecommandeajoute.php" class="btn btn-primary float-end"><li class="fas fa-shopping-cart"></li> Nouveau</a><br><br>
                            <?php include('message.php')?>

                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped" id="table1" width="100%" cellspacing="0">
                                    <thead class="table-primary">
                                        <tr>
                                            <th class="text-center">Id</th>
                                            <th class="text-center">Idcommande</th>
                                            <th class="text-center">Idproduit</th>
                                            <th class="text-center">Idclient</th>
                                            <th class="text-center">Nom</th>
                                            <th class="text-center">Nom de produit</th>
                                            <th class="text-center">Quantité</th>
                                            <th class="text-center" colspan="3">Action</th> 
                                        </tr>
                                    </thead>
                                    <tbody class="text-center">
                                        <?php  foreach($typep as $typepp) :?>
                                            <tr>
                                            <td><?=  $typepp->idl;  ?></td>
                                             <td><?= $typepp->idc; ?></td>
                                             <td><?= $typepp->idp; ?></</td>
                                             <td><?= $typepp->id; ?></</td>
                                             <td><?= $typepp->nomc_client; ?></td>
                                             <td><?= $typepp->nom; ?></</td>
                                             <td><?= $typepp->quantite; ?></</td>
                                            <td>
                                            <a class="btn btn-info " href="lignedecommandemodif.php?idl=<?= $typepp->idl;  ?>"><li class="fas fa-pencil-alt"></li></a>
										    <a onclick="return confirm('Voulez vous vraiments supprimer')" class="btn btn-danger" href="lignedecommandesupr.php?idl=<?= $typepp->idl;  ?>"><li class="fas fa-trash"></li></a>
                                            <a class="btn btn-success " href="factureajoute1.php?idc=<?= $typepp->idc;  ?>"><li class="fas fa-fw fa-file-invoice"></li>Facture</a>
                                            </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                  
                                </table>
                            </div>
                        </div>
                    </div>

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
    <script src="assets/vendors/simple-datatables/simple-datatables.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <script>
        // Simple Datatable
        let table1 = document.querySelector('#table1');
        let dataTable = new simpleDatatables.DataTable(table1);
    </script>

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