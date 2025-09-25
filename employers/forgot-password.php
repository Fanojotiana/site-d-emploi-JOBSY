<?php
session_start();
//Database Configuration File
include('includes/config.php');
error_reporting(0);
if (isset($_POST['submit'])) {

  // Getting post values
  $email = $_POST['emailid'];
  $companyname = $_POST['companyname'];
  $password = $_POST['password'];
  //new password hasing 
  $options = ['cost' => 12];
  $hashednewpass = password_hash($password, PASSWORD_BCRYPT, $options);
  // Fetch data from database on the basis of email and mobile
  $sql = "SELECT id FROM tblemployers WHERE EmpEmail = :email AND CompnayName = :companyname";
  $query = $dbh->prepare($sql);
  $query->execute([
    ':email' => $email,
    ':companyname' => $companyname
  ]);

  $results = $query->fetchAll(PDO::FETCH_OBJ);
  if ($query->rowCount() > 0) {
    $sql = "UPDATE tblemployers SET EmpPassword = :hashednewpass WHERE EmpEmail = :email AND CompnayName = :companyname";
    $query = $dbh->prepare($sql);
    $query->execute([
      ':hashednewpass' => $hashednewpass,
      ':email' => $email,
      ':companyname' => $companyname
    ]);

    echo "<script>alert('Mot de passe à jour');</script>";
    echo "<script type='text/javascript'> document.location ='emp-login.php'; </script>";
  }
  //if username or email not found in database
  else {
    echo "<script>alert('Echec');</script>";
  }
}
?>

<!DOCTYPE html>

<html>

<head>
  <title>Reinitialisation de mot de passe</title>

  <link href="../css/custom.css" rel="stylesheet" type="text/css">
  <link href="../css/bootstrap.css" rel="stylesheet" type="text/css">
  <link href="../css/color.css" rel="stylesheet" type="text/css">
  <link href="../css/responsive.css" rel="stylesheet" type="text/css">
  <link href="../css/owl.carousel.css" rel="stylesheet" type="text/css">
  <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
  <link href="../css/jquery.mCustomScrollbar.css" rel="stylesheet" type="text/css">
  <link href='https://fonts.googleapis.com/css?family=Roboto:400,300,300italic,500,700,900' rel='stylesheet' type='text/css'>
  <script type="text/javascript">
    function checkpass() {
      if (document.changepassword.newpassword.value != document.changepassword.confirmpassword.value) {
        alert('Le nouveau mot de passe et la confirmation ne correspondent pas');
        document.changepassword.confirmpassword.focus();
        return false;
      }
      return true;
    }
  </script>
</head>



<body class="theme-style-1">

  <!--WRAPPER START-->

  <div id="wrapper">

    <?php include('includes/header.php'); ?>
    <!--HEADER END-->

    <section id="inner-banner" style="background:#e0e0e0; color: black" ;" class="welcome-banner">
      <div class="container">
        <h1 style="color: black;">Reinitialisation de mot de passe</h1>
      </div>
    </section>





    <!--MAIN START-->

    <div id="main">
      <!--SIGNUP SECTION START-->

      <section class="signup-section">

        <div class="container">

          <div class="holder">

            <div class="thumb"><img src="../images/account.png" alt="img"></div>

            <form method="post" name="changepassword" onsubmit="return checkpass();">

              <div class="input-box"> <i class="fa fa-envelope-square"></i>

                <input type="text" placeholder="Email enregistré" name="emailid" autocomplete="off" required>

              </div>

              <div class="input-box"> <i class="fa fa-envelope-square"></i>

                <input type="text" placeholder="Nom de l'entrprise enregistré" name="companyname" autocomplete="off" required>

              </div>

              <div class="input-box"> <i class="fa fa-unlock"></i>
                <input type="password" class="form-control" name="password" id="newpassword" required placeholder="Nouveau mot de passe">

              </div>

              <div class="input-box"> <i class="fa fa-unlock"></i>
                <input type="password" class="form-control" name="password" id="confirmpassword" required placeholder="Confirmation du nouveau mot de passe">

              </div>

              <div class="input-box">
                <input style="background-color: green;" type="submit" value="Valider" name="submit">
              </div>

              <b>Ou</b>

              <div class="login-social">
                <em>Avez-vous deja un compte ? <a href="sign-in.php">Connectez-vous maintentant</a></em>
              </div>

            </form>
            <a href="../index.php"><i class="fa fa-home" aria-hidden="true" style="font-size: 30px;padding-top: 10px"></i> Retour</a>
          </div>

        </div>

      </section>

      <!--SIGNUP SECTION END-->



    </div>

    <!--MAIN END-->



    <!--FOOTER START-->
    <?php include('includes/footer.php'); ?>
    <!--FOOTER END-->

  </div>

  <script src="../js/jquery-1.11.3.min.js"></script>
  <script src="../js/bootstrap.min.js"></script>
  <script src="../js/owl.carousel.min.js"></script>
  <script src="../js/jquery.velocity.min.js"></script>
  <script src="../js/jquery.kenburnsy.js"></script>
  <script src="../js/jquery.mCustomScrollbar.concat.min.js"></script>
  <script src="../js/jquery.noconflict.js"></script>
  <script src="../js/theme-scripts.js"></script>
  <script src="../js/form.js"></script>
  <script src="../js/custom.js"></script>

</body>

</html>