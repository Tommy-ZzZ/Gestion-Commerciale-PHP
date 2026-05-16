<?php
session_start(); 

include('db.php');

$id = $cat = $nom = $tel = $email = $add = '';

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
    <!-- ... (votre en-tête HTML) ... -->
</head>
<body>
    <!-- ... (votre code HTML existant) ... -->

    <?php if (isset($_SESSION['message'])) : ?>
        <div class="alert alert-danger">
            <?php echo $_SESSION['message']; ?>
        </div>
    <?php
        unset($_SESSION['message']);
    endif;
    ?>

    <!-- Votre formulaire HTML -->
    <form action="" method="POST">
        <div class="mb-3">
            <label for="">Idclient</label>
            <input type="text" class="form-control" name="id" value="<?php echo $id; ?>" required>
        </div>
        <div class="mb-3">
            <label for="">Categorie</label>
            <select name="cat" id="" class="form-select" required>
                <option value="Grossiste" <?php if ($cat === 'Grossiste') echo 'selected'; ?>>Grossiste</option>
                <option value="Detaillant" <?php if ($cat === 'Detaillant') echo 'selected'; ?>>Detaillant</option>
                <option value="Consomateurs" <?php if ($cat === 'Consomateurs') echo 'selected'; ?>>Consomateurs</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="">Nom et prenom</label>
            <input type="text" class="form-control" name="nom" value="<?php echo $nom; ?>" required>
        </div>
        <div class="mb-3">
            <label for="">Telephone</label>
            <input type="text" class="form-control" name="tel" value="<?php echo $tel; ?>" required>
        </div>
        <div class="mb-3">
            <label for="">Email</label>
            <input type="text" class="form-control" name="email" value="<?php echo $email; ?>" required>
        </div>
        <div class="mb-3">
            <label for="">Adresse</label>
            <input type="text" class="form-control" name="add" value="<?php echo $add; ?>" required>
        </div>
        <div class="mb-3">
            <button class="btn btn-primary">Mettre à jour</button>
            <a href="clientliste.php" class="btn btn-danger">Annuler</a>
        </div>
    </form>
</body>
</html>
