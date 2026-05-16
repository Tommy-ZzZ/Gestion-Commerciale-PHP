<?php

session_start();
require ('db.php');
$sql = "SELECT * FROM produit";
$statement = $conn->query($sql);
$produits = $statement->fetchAll(PDO::FETCH_ASSOC);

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
                                <h5 class="d-inline">Liste des produits</h5>
                                <a href="produitajoute.php" class="btn btn-primary float-end"><i class="fas fa-plus"></i> Noveau</a>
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
                                            <th>Idproduit</th>
                                            <th>Nom</th>
                                            <th>Type</th>
                                            <th>Prix_de_gros</th>
                                            <th>prix_detaillant</th>
                                            <th>Prix_consomateurs</th>
                                            <th>Quantite</th>
                                            <th colspan="2">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-center" id="tableBody">
                                            <?php
                                            $perPage = 3;
                                            $page = isset($_GET['page']) ? $_GET['page'] : 1;
                                            $start = ($page - 1) * $perPage;
                                            $produitsToShow = array_slice($produits, $start, $perPage);
                                            foreach ($produitsToShow as $produit) : ?>
                                                <tr>
                                                    <td><?= $produit['idp']; ?></td>
                                                    <td><?= $produit['type']; ?></td>
                                                    <td><?= $produit['nom']; ?></td>
                                                    <td><?= $produit['prix_gros']; ?></td>
                                                    <td><?= $produit['prix_detaillant']; ?></td>
                                                    <td><?= $produit['prix_consom']; ?></td>
                                                    <td><?= $produit['quantite']; ?></td>
                                                    <td>
                                                      <a class="btn btn-info " href="produitmodif.php?idp=<?= $produit['idp']; ?>"><li class="fas fa-pencil-alt"></li></a>
		                                              <a onclick="return confirm('Voulez vous vraiments supprimer')" class="btn btn-danger" href="produitsupr.php?idp=<?= $produit['idp']; ?>"><li class="fas fa-trash"></li></a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <?php
                                if (count($produits) > $perPage) {
                                    $pageCount = ceil(count($produits) / $perPage);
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