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
    $input_password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM user WHERE email = :email AND mdp = :password");
    $stmt->bindParam(':email', $input_email);
    $stmt->bindParam(':password', $input_password);
    $stmt->execute();

    if ($stmt->rowCount() == 1) {

      header("Location: index.php");
      exit();
    } else {
      $_SESSION['messagel'] = "Vos informations de connexion sont incorrectes.";
      header("Location: login-v2.php");
      exit();
    }
  } catch (PDOException $e) {
    echo "Erreur de connexion à la base de données : " . $e->getMessage();
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gestion de vente login</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <style>
    .image-bg {
      background-image: url('img/degustation-vins.png');
    }

    .card-header {
      text-align: center;
    }

    .card-header a {
      text-decoration: none;
      font-size: 24px;
      font-weight: bold;
      color: #333;
    }

    .error-message {
      color: red;
    }
  </style>
</head>
<body class="hold-transition login-page image-bg">
<div class="login-box">
  <!-- /.login-logo -->
  <div class="card card-outline card-primary">
    <div class="card-header text-center">
      <a href="index.php"><b>LAZAN'I</b> BETSILEO</a>
    </div>
    <div class="card-body">
      <?php if (isset($_SESSION['messagel'])): ?>
        <div class="error-message">
          <?php echo $_SESSION['messagel']; ?>
        </div>
      <?php endif; ?>

      <form action="" method="post">
        <div class="input-group mb-3">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
          <input type="email" name="email" class="form-control" placeholder="Email" required>
        </div>
        <div class="input-group mb-3">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
          <input type="password" name="password" class="form-control" placeholder="Votre mot de passe" required>
        </div>
        <div class="row">
          <div class="col-7">
            <div class="icheck-primary">
              <input type="checkbox" id="remember">
              <label for="remember">
              </label>
            </div>
          </div>
          <!-- /.col -->
          <div class="col-5">
            <button type="submit" class="btn btn-primary btn-block">Connexion</button>
          </div>
          <!-- /.col -->
        </div>
      </form>
    </div>
    <!-- /.card-body -->
  </div>
  <!-- /.card -->
</div>
<!-- /.login-box -->

<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
</body>
</html>
