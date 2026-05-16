<?php
session_start();
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "gestion_de_vente_vin";

        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $input_email = $_POST['email'];
        $input_password = $_POST['motdepasse'];

        $stmt = $conn->prepare("SELECT * FROM user WHERE email = :email AND mdp = :password");
        $stmt->bindParam(':email', $input_email);
        $stmt->bindParam(':password', $input_password);
        $stmt->execute();

        if ($stmt->rowCount() == 1) {
            header("Location: index.php");
            exit();
        } else {
            $message = '<div class="alert alert-danger" role="alert">Erreur : Vos informations de connexion sont incorrectes.</div>';
            echo '<script>
            setTimeout(function() {
                document.querySelector(".alert-danger").style.display = "none";
            }, 3000);
        </script>';
        }
    } catch (PDOException $e) {
        echo "Erreur de connexion à la base de données : " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion</title>

    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
   
    <style>
        body {
            background-image: url('img/degustation-vins.png');
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }

        .login-form {
            max-width: 500px; 
            width: 100%;
        }

        .card {
            width: 400px;
            max-width: 500px; 
            margin: 0 auto;
        }

        .card-header {
            background-color: #007bff;
            color: white;
            text-align: center;
           /* padding: 1.25rem;*/
        }

        .card-body {
            padding: 1.25rem;
        }
    </style>
</head>
<body>

<div class="card">
    <div class="card-header">
        <h3>Authentification</h3>
        <?php echo $message; ?>
    </div>
    <div class="card-body">
        <div class="login-form">
            <form method="POST">
            <label for="username" class="form-label">Email</label>
                <div class="input-group mb-3">
                    <span class="input-group-text bg-dark">
                        <i class="fas fa-envelope text-white"></i>
                    </span>
                    <input type="email" class="form-control" id="username" name="email" required>
                </div>
                <label for="password" class="form-label">Mot de passe</label>
                <div class="input-group mb-3">
                    <span class="input-group-text bg-dark">
                        <i class="fas fa-lock text-white"></i>
                    </span>
                    <input type="password" class="form-control" id="password" name="motdepasse" required>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="remember">
                    <label class="form-check-label" for="remember">Se souvenir de moi</label>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Connexion</button>
            </form>
        </div>
    </div>
</div>

<script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>
