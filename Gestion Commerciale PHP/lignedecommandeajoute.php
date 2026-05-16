<?php
session_start();
try {
    $pdo = new PDO("mysql:host=localhost;dbname=gestion_de_vente_vin", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Erreur de connexion à la base de données : " . $e->getMessage();
    die();
}
?>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_commande = $_POST['id_commande'];
    $id_produit = $_POST['id_produit'];
    $quantite_demandee = $_POST['quantite_demandee'];

    $query_quantite_produit = "SELECT quantite, prix_gros, prix_detaillant, prix_consom FROM produit WHERE idp = :id_produit";
    $stmt_quantite_produit = $pdo->prepare($query_quantite_produit);
    $stmt_quantite_produit->bindParam(':id_produit', $id_produit, PDO::PARAM_STR);
    $stmt_quantite_produit->execute();
    $row_quantite_produit = $stmt_quantite_produit->fetch(PDO::FETCH_ASSOC);

    $quantite_produit = $row_quantite_produit['quantite'];
    $prix1_produit = $row_quantite_produit['prix_gros'];
    $prix2_produit = $row_quantite_produit['prix_detaillant'];
    $prix3_produit = $row_quantite_produit['prix_consom'];

    if ($quantite_produit !== null) {
        if ($quantite_demandee < 100) {
            $montant_total = $quantite_demandee * $prix3_produit;
        } elseif ($quantite_demandee >= 100 && $quantite_demandee < 200) {
            $montant_total = $quantite_demandee * $prix2_produit;
        } elseif ($quantite_demandee >= 200) {
            $montant_total = $quantite_demandee * $prix1_produit;
        }

        if ($quantite_demandee <= $quantite_produit) {
            $query_ajout_ligne_commande = "INSERT INTO ligne (idc, idp, quantite) VALUES (:id_commande, :id_produit, :quantite_demandee)";
            $stmt_ajout_ligne_commande = $pdo->prepare($query_ajout_ligne_commande);
            $stmt_ajout_ligne_commande->bindParam(':id_commande', $id_commande, PDO::PARAM_STR);
            $stmt_ajout_ligne_commande->bindParam(':id_produit', $id_produit, PDO::PARAM_STR);
            $stmt_ajout_ligne_commande->bindParam(':quantite_demandee', $quantite_demandee, PDO::PARAM_INT);
            $stmt_ajout_ligne_commande->execute();

            $nouvelle_quantite_produit = $quantite_produit - $quantite_demandee;
            $query_maj_quantite_produit = "UPDATE produit SET quantite = :nouvelle_quantite_produit WHERE idp = :id_produit";
            $stmt_maj_quantite_produit = $pdo->prepare($query_maj_quantite_produit);
            $stmt_maj_quantite_produit->bindParam(':nouvelle_quantite_produit', $nouvelle_quantite_produit, PDO::PARAM_INT);
            $stmt_maj_quantite_produit->bindParam(':id_produit', $id_produit, PDO::PARAM_STR);
            $stmt_maj_quantite_produit->execute();

            $_SESSION['messagee'] = "Ligne de commande ajoutée avec succès. Montant total : $montant_total";
            header("location: lignedecommandeajoute.php");
        } else {
            $_SESSION['messagee'] = "Impossible d'ajouter la ligne de commande. La quantité commandée est supérieure à la quantité disponible dans le produit.";
            header("location: lignedecommandeajoute.php");
        }
    } else {
        $_SESSION['message'] = "Identifiants de commande ou de produit non valides.";
    }
}
?>
<?php

$sqlClients = "SELECT id, nomc FROM client";
$stmtClients = $pdo->query($sqlClients);

$clients = $stmtClients->fetchAll(PDO::FETCH_ASSOC);


$clientsFiltrés = $clients;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['recherche'])) {
    $recherche = $_POST['recherche'];
    $clientsFiltrés = array_filter($clients, function ($client) use ($recherche) {
        return stripos($client['nomc'], $recherche) !== false || $client['id'] == $recherche;
    });
}
?>

<?php
$sqlProduits = "SELECT idp, nom, quantite FROM produit";
$stmtProduits = $pdo->query($sqlProduits);
$produits = $stmtProduits->fetchAll(PDO::FETCH_ASSOC);
$produitsFiltrés = $produits;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['recherche1'])) {
    $recherche1 = $_POST['recherche1'];
    $produitsFiltrés = array_filter($produits, function ($produit) use ($recherche1) {
        return stripos($produit['nom'], $recherche1) !== false || $produit['idp'] == $recherche1 || $produit['quantite'] == $recherche1;
    });
}
?>
<?php

$sqlCommandes = "SELECT c.idc, cl.nomc FROM commande c
                INNER JOIN client cl ON c.idcl = cl.id";
$stmtCommandes = $pdo->query($sqlCommandes);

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
                                    <h5 class="d-inline text-primary">Nouveau détail commande</h5>
                                    <p><?php include('messagee.php');?></p>
                               </div>  
                                <div class="card-body">
                                    <form action="" method="POST">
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
                                        <label for="">Idproduit</label>
                                        <div class="input-group mb-3">
                                             <div class="input-group-append">
                                                 <div class="input-group-text">
                                                 <select name="id_produit" id="produits">
                                                    <?php foreach ($produitsFiltrés as $produit) : ?>
                                                        <option value="<?php echo $produit['idp']; ?>">
                                                            <?php echo $produit['nom'] . ' - ID: ' . $produit['idp'] . ' - Quantité: ' . $produit['quantite']; ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                                  </div>
                                             </div>
                                             <input type="text" name="recherche1" id="recherche1" class="form-control" placeholder="Rechercher par nom produit" oninput="filterProduits()">
                                         </div>
                                        <label for="">Quantité</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <span class="fas fa-cubes"></span>
                                                </div>
                                            </div>
                            
                                            <input type="number" class="form-control" name="quantite_demandee" required placeholder="Entrez votre   quantité...">
                                        </div>
                                        <div class="mb-3">
                                            <button class="btn btn-primary">Ajouter</button>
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
<script>
    function filterProduits() {
        var input = document.getElementById('recherche1');
        var select = document.getElementById('produits');
        var produits = <?php echo json_encode($produits); ?>;
        var filteredProduits = produits.filter(function (produit) {
            return produit.nom.toLowerCase().includes(input.value.toLowerCase()) ||
                produit.idp == input.value ||
                produit.quantite == input.value;
        });

        while (select.options.length > 1) {
            select.remove(1);
        }

        var defaultOption = new Option('Sélectionnez un produit', '');
        select.add(defaultOption);

        filteredProduits.forEach(function (produit) {
            var option = new Option(produit.nom + ' - ID: ' + produit.idp + ' - Quantité: ' + produit.quantite, produit.idp);
            select.add(option);
        });
    }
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