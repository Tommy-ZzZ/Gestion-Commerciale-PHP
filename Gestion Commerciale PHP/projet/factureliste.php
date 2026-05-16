<?php

session_start();
require ('db.php');
$sql = "SELECT facture.idf, facture.idc, facture.montant_total, facture.restp, facture.datef, client.nomc AS nom_client
        FROM facture
        INNER JOIN commande ON facture.idc = commande.idc
        INNER JOIN client ON commande.idcl = client.id";
$statement = $conn->query($sql);
$factures = $statement->fetchAll(PDO::FETCH_ASSOC);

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
                <div class="container-fluid  ">
                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 style="font-family: cursive;" class="h3 mb-0 text-gray-800">Gestion de vente</h1>
                    </div>
                    <div class="card shadow mb-4">
                            <div class="card-header">
                                <h5 class="d-inline">Liste des facture</h5>
                                <a href="factureajoute.php" class="btn btn-primary float-end"><i class="fas fa-plus"></i> Noveau</a>
                                <?php include('message.php');?>
                            </div>
                            <div class="card-body">
                                <form action="">
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" id="searchInput" placeholder="Rechercher ...">
                                        <span class="input-group-text bg-dark">
                                            <i class="fas fa-search text-white"></i>
                                        </span>
                                    </div>
                                </form>
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="table-primary">
                                            <tr class="text-center"> 
                                            <th>IdFacture</th>
                                            <th>Idcommande</th>
                                            <th>Nom de client</th>
                                            <th>Montant_total</th>
                                            <th>Reste_à_payer</th>
                                            <th>Date</th>
                                            <th colspan="3">Action</th> 
                                        </tr>
                                            </tr>
                                        </thead>
                                        <tbody class="text-center" id="tableBody">
                                            <?php
                                            $perPage = 3;
                                            $page = isset($_GET['page']) ? $_GET['page'] : 1;
                                            $start = ($page - 1) * $perPage;
                                            $factureToShow = array_slice($factures, $start, $perPage);
                                            foreach ($factureToShow as $facture) : ?>
                                                <tr>
                                                    <td><?= $facture['idf']; ?></td>
                                                    <td><?= $facture['idc']; ?></td>
                                                    <td><?= $facture['nom_client']; ?></td>
                                                    <td><?= $facture['montant_total']; ?></td>
                                                    <td><?= $facture['restp']; ?></td>
                                                    <td><?= $facture['datef']; ?></td>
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
                                <?php
                                if (count($factures) > $perPage) {
                                    $pageCount = ceil(count($factures) / $perPage);
                                    echo '<ul class="pagination justify-content-center">';
                                    if ($page > 1) {
                                        echo '<li class="page-item"><a class="page-link" href="?page=' . ($page - 1) . '">Précédent</a></li>';
                                    }
                                    for ($i = 1; $i <= $pageCount; $i++) {
                                        echo '<li class="page-item ' . ($i == $page ? 'active' : '') . '"><a class="page-link" href="?page=' . $i . '">' . $i . '</a></li>';
                                    }
                                    if ($page < $pageCount) {
                                      echo '<li class="page-item"><a class="page-link" href="?page=' . ($page + 1) . '">Suivant</a></li>';
                                    }
                                    echo '</ul>';
                                }
                                ?>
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

     
      <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../bootstrap/js/bootstrap.min.js"></script>
    <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="../js/sb-admin-2.min.js"></script>
    <script>
        // Fonction de recherche
        document.getElementById('searchInput').addEventListener('keyup', function() {
            const searchValue = this.value.toLowerCase();
            const tableBody = document.getElementById('tableBody');
            const rows = tableBody.getElementsByTagName('tr');
            for (let row of rows) {
                const cells = row.getElementsByTagName('td');
                let found = false;
                for (let cell of cells) {
                    if (cell.textContent.toLowerCase().includes(searchValue)) {
                        found = true;
                        break;
                    }
                }
                if (found) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        });
    </script>

</body>

</html>