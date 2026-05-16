<?php
session_start();
require('db.php');

$sql = "SELECT p.idpa, p.idf, p.montant_payer, p.rest_payer, p.mode_p, p.datep, c.id AS id, c.nomc
        FROM payement p
        INNER JOIN facture f ON p.idf = f.idf
        INNER JOIN commande cmd ON f.idc = cmd.idc
        INNER JOIN client c ON cmd.idcl = c.id";

$statement = $conn->prepare($sql);
$statement->execute();
$typep = $statement->fetchAll(PDO::FETCH_OBJ);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- ... Vos en-têtes et liens CSS ... -->
</head>

<body id="page-top">
    <div id="wrapper">
        <?php include('sidebar.php'); ?>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <?php include('navbar.php'); ?>
                <div class="container-fluid">
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 style="font-family: cursive;" class="h3 mb-0 text-gray-800">Gestion de vente</h1>
                    </div>
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h4 class="d-inline text-primary">Liste des paiements</h4>
                            <a href="payementajoute.php" class="btn btn-primary float-end"><i class="fas fa-money-bill-wave "></i> Nouveau</a><br><br>
                            <?php include('message.php'); ?>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped" id="table1" width="100%" cellspacing="0">
                                    <thead class="table-primary">
                                        <tr>
                                            <th class="text-center">Idpaiement</th>
                                            <th class="text-center">Idfacture</th>
                                            <th class="text-center">Montant payé</th>
                                            <th class="text-center">Reste à payer</th>
                                            <th class="text-center">Mode de paiement</th>
                                            <th class="text-center">Date de paiement</th>
                                            <th class="text-center">ID Client</th>
                                            <th class="text-center">Nom du Client</th>
                                            <th class="text-center" colspan="2">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center">
                                        <?php foreach ($typep as $typepp) : ?>
                                            <tr>
                                                <td><?= $typepp->idpa; ?></td>
                                                <td><?= $typepp->idf; ?></td>
                                                <td><?= $typepp->montant_payer; ?></td>
                                                <td><?= $typepp->rest_payer; ?></td>
                                                <td><?= $typepp->mode_p; ?></td>
                                                <td><?= $typepp->datep; ?></td>
                                                <td><?= $typepp->id; ?></td>
                                                <td><?= $typepp->nomc; ?></td>
                                                <td>
                                                    <a class="btn btn-info " href="payementmodif.php?idpa=<?= $typepp->idpa;  ?>"><i class="fas fa-pencil-alt"></i></a>
                                                    <a onclick="return confirm('Voulez-vous vraiment supprimer')" class="btn btn-danger" href="payementsup.php?idpa=<?= $typepp->idpa;  ?>"><i class="fas fa-trash"></i></a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Your Annoyme 2023</span>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <!-- ... Vos scripts JavaScript ... -->
</body>

</html>
