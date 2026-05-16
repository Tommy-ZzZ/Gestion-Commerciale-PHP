<?php
session_start();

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
          $_SESSION['messagee'] = "Vos informations de connexion sont incorrectes.";
            header("Location: login-v2.php");
            exit();
        }
    } catch (PDOException $e) {
        echo "Erreur de connexion à la base de données : " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <style>
        body {
            background-image: url('img/vin et raisin.png');
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        #login-container {
          /*background-color: rgba(255, 255, 255, 0.8);  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);/* Couleur de fond transparente */
            background-color: #fff;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 5px;
            display: flex;
            max-width: 800px;
        }

        #company-info {
            flex: 1;
            padding: 30px;
        }

        #company-info img {
            max-width: 100%;
            height: auto;
        }

        #login-form {
            flex: 1;
            padding: 30px;
        }

        #login-form h2 {
           font-family: cursive;
            font-size: 24px;
            margin-bottom: 20px;
        }

        #login-form input[type="email"],
        #login-form input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        #login-form button {
            background-color: #007BFF;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        #login-form button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div id="login-container">
        <div id="company-info">
            <img src="img/iv0h11op.png" alt="Logo de l'entreprise">
        </div>
        <div id="login-form">
            <h2>Bienvenu dans ce application</h2>
            <p><?php include('messagee.php');?></p>
             
            <form action="" method="post">
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="motdepasse" placeholder="Mot de passe" required>
                <button type="submit">Connexion</button>
            </form>
        </div>
    </div>
<script src="bootstrap/js/bootstrap.min.js"></script>
</body>
</html>
