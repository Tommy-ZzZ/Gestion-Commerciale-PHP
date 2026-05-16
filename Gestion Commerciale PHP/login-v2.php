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
    <link rel="stylesheet" href="">
    <title>Connexion</title>
    <style>
        body {
    background-image: url('img/degustation-vins.png');
    font-family: Arial, sans-serif;
    background-color: #f0f0f0;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.login-containere {
    background-color: #ffffff;
    border: 1px solid #ddd;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
    padding: 20px;
    text-align: center;
    width: 400px;
    display: flex; /* Utilisation de flexbox pour centrer verticalement */
    flex-direction: column; /* Empiler les éléments verticalement */
    align-items: center; /* Centrer verticalement le contenu */
}

.logo img {
    width: 290px;
    height: 200px;
    margin: 0 auto;
    border-radius: 50%;
}

.logo h1 {
    font-size: 24px;
    margin: 10px 0;
}

.login-form h2 {
    font-size: 24px;
}

.login-forme label {
    display: block;
    margin-top: 20px;
    font-weight: bold;
}

.login-forme input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    text-align: center; /* Centrer le texte dans l'input */
}

.login-forme button {
    background-color: #007bff;
    color: #fff;
    border: none;
    border-radius: 4px;
    padding: 10px 20px;
    font-size: 16px;
    margin-top: 20px;
    cursor: pointer;
}

.login-forme button:hover {
    background-color: #0056b3;
}
    </style>
</head>
<body>
    <div class="login-containere">
        <div class="logo">
            <img src="img/iv0h11op.png" alt="Logo de l'entreprise">
            <p style="color: red;"><?php include('messagee.php');?></p>
        </div>
        <form class="login-forme" method="POST">
            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email" placeholder="Email" required>
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="motdepasse" placeholder="Mot de passe" required>
            <button type="submit">Se connecter</button>
        </form>
    </div>
    <script src="bootstrap/js/bootstrap.min.js"></script>
</body>
</html>
