<?php
session_start();
// Database 
require_once 'function/config.php';
// error_reporting(0);

// Vérifie Session
if (strlen($_SESSION['jsid']) == 0) {
  header('location:logout.php');
} else {
  if (isset($_POST['submit'])) {
    // Récupération et nettoyage des données du formulaire
    $employername = trim($_POST['employername']);
    $toe = trim($_POST['toe']);
    $desi = trim($_POST['designation']);
    $ctc = trim($_POST['ctc']);
    $fdate = $_POST['fdate'];
    $tdate = $_POST['tdate'];
    $skills = trim($_POST['skills']);
    $uid = $_SESSION['jsid'];

    // Vérification des dates
    if ($tdate && $fdate && $tdate < $fdate) {
      echo '<script>alert("La date de fin doit être postérieure à la date de début.")</script>';
    } else {
      $sql = "INSERT INTO tblexperience(UserID, EmployerName, EmployementType, Designation, Ctc, FromDate, ToDate, Skills) 
              VALUES(:uid, :employername, :toe, :desi, :ctc, :fdate, :tdate, :skills)";
      $query = $dbh->prepare($sql);
      $result = $query->execute([
        ':uid' => $uid,
        ':employername' => $employername,
        ':toe' => $toe,
        ':desi' => $desi,
        ':ctc' => $ctc,
        ':fdate' => $fdate,
        ':tdate' => $tdate,
        ':skills' => $skills
      ]);

      if ($result) {
        echo '<script>alert("Succès.")</script>';
        echo "<script>window.location.href ='my-profile.php'</script>";
      } else {
        echo '<script>alert("Erreur lors de l\'insertion.")</script>';
      }
    }
  }
?>


  <!DOCTYPE html>
  <html>

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Utilisateur | Ajout Detail d'expérience</title>
    <link href="css/custom.css" rel="stylesheet" type="text/css">
    <link href="css/bootstrap.css" rel="stylesheet" type="text/css">
    <link href="css/color.css" rel="stylesheet" type="text/css">
    <link href="css/responsive.css" rel="stylesheet" type="text/css">
    <link href="css/owl.carousel.css" rel="stylesheet" type="text/css">
    <link href="css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <link href="css/editor.css" type="text/css" rel="stylesheet" />
    <link href="css/jquery.mCustomScrollbar.css" rel="stylesheet" type="text/css">
    <link href='https://fonts.googleapis.com/css?family=Roboto:400,300,300italic,500,700,900' rel='stylesheet' type='text/css'>
    <script src="http://js.nicedit.com/nicEdit-latest.js" type="text/javascript"></script>
    <script type="text/javascript">
      bkLib.onDomLoaded(nicEditors.allTextAreas);
    </script>
  </head>

  <body class="theme-style-1">
    <div id="wrapper">
      <!--HEADER START-->
      <?php require_once 'layouts/header.php'; ?>
      <!--HEADER END-->


      <!--INNER BANNER START-->
      <section id="inner-banner" style="background:#e0e0e0;" class="welcome-banner">

        <div class="container">

          <h1 class="fade-in-text" style="color: black;">Expérience candidat</h1>

        </div>

      </section>

      <!--INNER BANNER END-->



      <!--MAIN START-->

      <div id="main">
        <!--Signup FORM START-->
        <form name="" enctype="multipart/form-data" method="post">
          <section class="resum-form padd-tb">

            <div class="container">
              <!--Success and error message -->

              <?php if (@$error) { ?><div class="errorWrap">
                  <strong>ERREUR</strong> : <?php echo htmlentities($error); ?>
                </div><?php } ?>

              <?php if (@$msg) { ?><div class="succMsg">
                  <strong>Succès</strong> : <?php echo htmlentities($msg); ?>
                </div><?php } ?>

              <div class="row">



                <div>
                  <div class="col-md-6 col-sm-6">
                    <label>Nom de l'employer</label>
                    <input type="text" name="employername" placeholder="Entrer votre nom" required="true" autocomplete="off" value="" class="form-control">
                  </div>

                  <div class="col-md-6 col-sm-6">
                    <label>Type d'emploi</label>
                    <input type="text" name="toe" required="true" placeholder="Plein temps, temps partiel ..." autocomplete="off" value="" class="form-control">
                  </div>

                  <div class="col-md-6 col-sm-6">
                    <label>Intitulé du poste</label>
                    <input type="text" name="designation" placeholder="Ingénieur logiciel, développeur web ..." autocomplete="off" value="" required="true" class="form-control">
                    <label>Coût pour l’entreprise</label>
                    <input type="text" name="ctc" autocomplete="off" placeholder="Salaire" value="" class="form-control" pattern="[0-9]+">
                  </div>

                  <div class="col-md-6 col-sm-6">
                    <label>Date de début </label>
                    <input type="date" name="fdate" autocomplete="off" value="" class="form-control">
                  </div>

                  <div class="col-md-6 col-sm-6">
                    <label>Date de fin</label>
                    <input type="date" name="tdate" autocomplete="off" value="" class="form-control">
                  </div>
                  <div class="col-md-12">
                    <label>Compétences</label>
                    <textarea name="skills" class="form-control" placeholder="Entrez vos compétences"></textarea>
                  </div>

                </div>


                <div class="col-md-12">

                  <div class="btn-col" style="display: grid; justify-content: center; align-items: center;">

                    <input  type="submit" name="submit" value="Ajout" style="background-color: green;">

                  </div>

                </div>
              </div>

            </div>



          </section>
        </form>
      </div>

      <!--RESUME FORM END-->

    </div>

    <!--MAIN END-->



    <!--FOOTER START-->

    <?php require_once 'layouts/footer.php'; ?>
    <!--FOOTER END-->

    </div>


    <script src="js/jquery-1.11.3.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/jquery.velocity.min.js"></script>
    <script src="js/jquery.kenburnsy.js"></script>
    <script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
    <script src="js/editor.js"></script>
    <script src="js/jquery.accordion.js"></script>
    <script src="js/jquery.noconflict.js"></script>
    <script src="js/theme-scripts.js"></script>
    <script src="js/custom.js"></script>
  </body>

  </html>
<?php }
?>