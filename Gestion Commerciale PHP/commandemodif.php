<?php
session_start();
try {
    $pdo = new PDO("mysql:host=localhost;dbname=gestion_de_vente_vin", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Erreur de connexion à la base de données : " . $e->getMessage();
    die();
}
if (isset($_POST['idc'], $_POST['idcl'], $_POST['datec'])) {
  
        $id_commande = $_POST['idc'];
        $id_client = $_POST['idcl'];
        $date_commande = $_POST['datec'];
    
    
        $sqlInsertCommande = "UPDATE  commande SET  idcl = :id_client  , datec =  :date_commande WHERE idc = :id_commande " ;
        $stmtInsertCommande = $pdo->prepare($sqlInsertCommande);
        $stmtInsertCommande->bindValue(':id_commande', $id_commande, PDO::PARAM_STR);
        $stmtInsertCommande->bindValue(':id_client', $id_client, PDO::PARAM_STR);
        $stmtInsertCommande->bindValue(':date_commande', $date_commande);
        $stmtInsertCommande->execute();
        $_SESSION['message'] = "Modification avec succès";
        header("location: commandeliste.php");
   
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
if (isset($_GET['idc'])) {
    $id = $_GET['idc'];

    $sql1 = "SELECT * FROM commande WHERE idc = :id";
    $statement = $pdo->prepare($sql1);
    $statement->execute([':id' => $id]);

    if ($statement->rowCount() > 0) {
        $row = $statement->fetch(PDO::FETCH_ASSOC);
        $idc = $row['idc'];
        $idcl = $row['idcl'];
        $datec = $row['datec'];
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
                                    <h5 class="d-inline text-primary">Modification commande</h5>
                               </div>  
                                <div class="card-body">
                                    <form action="" method="POST">
                                     <div class="input-group mb-3">
                                        <div class="input-group-append">
                                            <div class="input-group-text">
                                                <span class="fas fa-barcode"></span>
                                            </div>
                                            </div>
                                            <input type="text" class="form-control" value="<?php echo $idc ?>" name="idc" required placeholder="Entrez votre  idcommande...">
                                        </div>
                                        <div class="input-group mb-3">
                                             <div class="input-group-append">
                                                 <div class="input-group-text">
                                                     <select name="idcl" id="client">
                                                         <option value="#">Sélectionnez un client</option>
                                                         <?php foreach ($clientsFiltrés as $client) : ?>
                                                             <option value="<?php echo $client['id']; ?>"><?php echo $client['nomc'] . ' - ID: ' . $client['id']; ?></option>
                                                         <?php endforeach; ?>
                                                     </select>
                                                  </div>
                                             </div>
                                             <input type="text" name="recherche" id="recherche" class="form-control"
                                                    placeholder="Rechercher par nom ou idclient" oninput="filterClients()">
                                         </div>
                     
                                        <div class="input-group mb-3">
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <span class="fas fa-calendar"></span>
                                                </div>
                                            </div>
                            
                                            <input type="date" value="<?php echo $datec ?>" class="form-control" name="datec" required placeholder="Entrez votre date...">
                                        </div>
                                        <div class="mb-3">
                                            <button class="btn btn-primary">Modifier</button>
                                            <a href="commandeliste.php" class="btn btn-danger">Annuler</a>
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
        function filterClients() {
            var input = document.getElementById('recherche');
            var select = document.getElementById('client');
            var clients = <?php echo json_encode($clients); ?>;
            var filteredClients = clients.filter(function (client) {
                return client.nomc.toLowerCase().includes(input.value.toLowerCase()) || client.id == input.value;
            });

            while (select.firstChild) {
                select.removeChild(select.firstChild);
            }

            var defaultOption = document.createElement('option');
            defaultOption.value = '';
            defaultOption.text = 'Sélectionnez un client';
            select.appendChild(defaultOption);

            filteredClients.forEach(function (client) {
                var option = document.createElement('option');
                option.value = client.id;
                option.text = client.nomc + ' - ID: ' + client.id;
                select.appendChild(option);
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