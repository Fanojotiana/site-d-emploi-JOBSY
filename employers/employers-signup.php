<?php
session_start();
//Database Configuration File
include('includes/config.php');
error_reporting(0);
if (isset($_POST['signup'])) {
  //Getting Post Values
  $conrnper = $_POST['concernperson'];
  $emaill = $_POST['email'];
  $cmpnyname = $_POST['companyname'];
  $tagline = $_POST['tagline'];
  $description = $_POST['description'];
  $website = $_POST['website'];
  //Password hashing
  $password = $_POST['empppassword'];
  $options = ['cost' => 12];
  $hashedpass = password_hash($password, PASSWORD_BCRYPT, $options);
  //getting logo
  $logo = $_FILES["logofile"]["name"];
  // get the image extension
  $extension = substr($logo, strlen($logo) - 4, strlen($logo));
  // allowed extensions
  $allowed_extensions = array(".jpg", "jpeg", ".png", ".gif");
  // Validation for allowed extensions .in_array() function searches an array for a specific value.
  if (!in_array($extension, $allowed_extensions)) {
    echo "<script>alert('Format invalide. Only jpg / jpeg/ png /gif format autorisé');</script>";
  } else {
    //rename the image file
    $logoname = md5($logo) . $extension;
    // Code for move image into directory
    move_uploaded_file($_FILES["logofile"]["tmp_name"], "employerslogo/" . $logoname);

    // Query for validation of  email-id
    $ret = "SELECT * FROM tblemployers WHERE EmpEmail = :uemail";
    $queryt = $dbh->prepare($ret);
    $queryt->execute([
      ':uemail' => $emaill
    ]);

    $results = $queryt->fetchAll(PDO::FETCH_OBJ);
    if ($queryt->rowCount() == 0) {
      // Query for Insertion
      $isactive = 1;
      $sql = "INSERT INTO tblemployers(ConcernPerson, EmpEmail, EmpPassword, CompnayName, CompanyTagline, CompnayDescription, CompanyUrl, CompnayLogo, Is_Active) 
        VALUES (:conrnper, :emaill, :hashedpass, :cmpnyname, :tagline, :description, :website, :logoname, :isactive)";
      $query = $dbh->prepare($sql);
      $query->execute([
        ':conrnper'   => $conrnper,
        ':emaill'     => $emaill,
        ':hashedpass' => $hashedpass,
        ':cmpnyname'  => $cmpnyname,
        ':tagline'    => $tagline,
        ':description' => $description,
        ':website'    => $website,
        ':logoname'   => $logoname,
        ':isactive'   => $isactive
      ]);

      $lastInsertId = $dbh->lastInsertId();
      if ($lastInsertId) {
        $msg = "Inscription réussie";
      } else {
        $error = "Une erreur est survenue. Merci de réessayer. ";
      }
    } else {
      $error = "L’adresse email existe déjà. Veuillez réessayer. ";
    }
  }
}
?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title> Recruteurs | Inscription</title>
  <!-- <link href="../css/custom.css" rel="stylesheet" type="text/css"> -->
  <link href="../css/bootstrap.css" rel="stylesheet" type="text/css">
  <link href="../css/color.css" rel="stylesheet" type="text/css">
  <link href="../css/responsive.css" rel="stylesheet" type="text/css">
  <link href="../css/owl.carousel.css" rel="stylesheet" type="text/css">
  <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
  <!-- <link href="../css/editor.css" type="text/css" rel="stylesheet" /> -->
  <link href="../css/jquery.mCustomScrollbar.css" rel="stylesheet" type="text/css">
  <link href='https://fonts.googleapis.com/css?family=Roboto:400,300,300italic,500,700,900' rel='stylesheet' type='text/css'>
  <link rel="stylesheet" id="css-main" href="../css/codebase.min.css">

  <!-- <script>
    function userAvailability() {
      $("#loaderIcon").show();
      jQuery.ajax({
        url: "check_emailavailability.php",
        data: 'email=' + $("#email").val(),
        type: "POST",
        success: function(data) {
          $("#user-availability-status1").html(data);
          $("#loaderIcon").hide();
        },
        error: function() {}
      });
    }
  </script> -->
</head>

<body>









  <!--MAIN START-->

  <div id="page-container" class="main-content-boxed">

    <main id="main-container">
      <!-- Success and error message -->
      <?php if (@$error) { ?><div class="errorWrap">
          <strong>ERREUR</strong> : <?php echo htmlentities($error); ?>
        </div><?php } ?>

      <?php if (@$msg) { ?><div class="succMsg">
          <strong>Succès</strong> : <?php echo htmlentities($msg); ?>
        </div><?php } ?>
      <!-- Page Content -->
      <div class="bg-image" style="background-image: url('../images/b4.jpg');">
        <div class="row mx-0 bg-black-op">

          <div class="hero-static col-md-6 col-xl-6 d-none d-md-flex align-items-md-end">
            <div class="p-30 invisible" data-toggle="appear">
              <p class="font-size-h3 font-w600 text-white">
              <h1 style="color: white;">Job<span style="color: coral;">Sy</span></h1>
              </p>

            </div>
          </div>
          <div class="hero-static col-md-6 col-xl-6 d-flex align-items-center bg-white invisible" data-toggle="appear" data-class="animated fadeInRight">
            <div class="content content-full">
              <div class="px-30 py-10">
                <a class="link-effect font-w700" href="../index.php">

                  <h1 style="color: black;">Recru<span style="color: coral;">teur</span></h1>
                </a>
                <h1 class="h3 font-w700 mt-30 mb-10" style="align-items: center; display: flex; display: flex; justify-content: center; text-decoration:underline;">Enregistrement</h1>
                <!-- <h2 class="h5 font-w400 text-muted mb-0">Please sign in</h2> -->
              </div>






              <!--Signup FORM START-->
              <form name="empsignup" enctype="multipart/form-data" method="post" class="js-validation-signin px-30">

                <div class="form-group row">
                  <div class="col-12">
                    <div class="form-material floating">
                      <input class="form-control" type="text" name="concernperson"  required autocomplete="off" />
                      <label> Nom de la personne concernée </label>
                    </div>
                  </div>
                </div>

                <div class="form-group row">
                  <div class="col-12">
                    <div class="form-material floating">
                      <input type="email" name="email" id="email" onBlur="userAvailability()" class="form-control" autocomplete="off" required>
                      <label>Votre Email</label>
                      <span id="user-availability-status1" style="font-size:12px;"></span>
                    </div>
                  </div>
                </div>

                <div class="form-group row">
                  <div class="col-12">
                    <div class="form-material floating">
                      <input type="password" name="empppassword"  class="form-control" autocomplete="off" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{6,}" title="at least one number and one uppercase and lowercase letter, and at least 6 or more characters" required>
                      <label>Mot de passe</label>
                    </div>
                  </div>
                </div>

                <div class="form-group row">
                  <div class="col-12">
                    <div class="form-material floating">
                      <input type="text" name="companyname" class="form-control" autocomplete="off" required>
                      <label>Nom de l’entreprise</label>
                    </div>
                  </div>
                </div>

                <div class="form-group row">
                  <div class="col-12">
                    <div class="form-material floating">
                      <input type="text" name="tagline" class="form-control" autocomplete="off" required>
                      <label>Slogan </label>
                    </div>
                  </div>
                </div>

                <div class="form-group row">
                  <div class="col-12">
                    <div class="form-material floating">
                      <h5 style="color: grey;">Description</h5>
                      <div class="text-editor-box">
                        <textarea name="description" autocomplete="off" class="form-control" required></textarea>
                      </div>
                    </div>
                  </div>
                </div>


                <div class="form-group row">
                  <div class="col-12">
                    <div class="form-material floating">
                      <input type="url" name="website" class="form-control" autocomplete="off">
                      <label>Site Web</label>
                    </div>
                  </div>
                </div>


                <div class="form-group row">
                  <div class="col-12">
                    <input type="file" name="logofile" class="form-control" required>
                    <label>Logo</label>
                  </div>
                </div>


                <div class="form-group">

                  <button type="submit" name="signup" id="submit" value="Sign up" class="btn btn-sm btn-hero btn-alt-primary">
                    <i class="fa fa-user mr-10"></i> Enregistrez

                  </button>
                  <div class="mt-30">

                    <a href="emp-login.php">Avez-vous déja un compte ? Connectez-vous !</a><br>
                    <a href="../index.php">Retour</a>
                  </div>
                </div>

              </form>
            </div>
          </div>
        </div>
      </div>
    </main>
    <!--RESUME FORM END-->

  </div>

  <!--MAIN END-->



  <!--FOOTER START-->


  <!--FOOTER END-->

  </div>


  <script src="../js/jquery-1.11.3.min.js"></script>
  <script src="../js/bootstrap.min.js"></script>
  <script src="../js/owl.carousel.min.js"></script>
  <script src="../js/jquery.velocity.min.js"></script>
  <script src="../js/jquery.kenburnsy.js"></script>
  <script src="../js/jquery.mCustomScrollbar.concat.min.js"></script>
  <!-- <script src="../js/editor.js"></script> -->
  <!-- <script src="../js/jquery.accordion.js"></script> -->
  <script src="../js/jquery.noconflict.js"></script>
  <script src="../js/theme-scripts.js"></script>
  <script src="../js/custom.js"></script>
  <script src="../js/form.js"></script>

  <script src="../js/codebase.js"></script>
  <script src="../js/core/js.cookie.min.js"></script>
  <script src="../js/core/jquery.slimscroll.min.js"></script>
  <script src="../js/core/jquery.scrollLock.min.js"></script>
  <script src="../js/core/jquery.appear.min.js"></script>
  <script src="../js/core/jquery.countTo.min.js"></script>
  <script src="../js/core/popper.min.js"></script>
  <script src="../js/plugins/jquery-validation/jquery.validate.min.js"></script>

  <!-- Page JS Code -->
  <script src="../js/pages/op_auth_signin.js"></script>

</body>

</html>