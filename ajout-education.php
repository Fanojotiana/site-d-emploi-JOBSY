<?php
session_start();
// Database 
require_once 'function/config.php';
error_reporting(0);

// Vérifie Session
if (strlen($_SESSION['jsid']) == 0) {
  header('location:logout.php');
} else {
  if (isset($_POST['submit'])) {
    // Getting Post Value
    $quali = $_POST['qualification'];
    $sorcname = $_POST['schorclgname'];
    $yop = $_POST['yop'];
    $stream = $_POST['stream'];
    $per = $_POST['percentage'];
    $cgpa = $_POST['cgpa'];
    // Getting User Id
    $uid = $_SESSION['jsid'];

    $ret = "SELECT Qualification from tbleducation where Qualification=:quali and UserID=:uid";
    $query = $dbh->prepare($ret);
    $query->execute([
      ':quali' => $quali,
      ':uid' => $uid
    ]);
    $results = $query->fetchAll(PDO::FETCH_OBJ);

    $ff = array();
    foreach ($results as $rt) {
      array_push($ff, $rt->Qualification);
    }

    if (in_array($quali, $ff)) {
      echo "<script>alert('Qualification existant');</script>";
    } else {
      $sql = "INSERT into tbleducation(UserID, Qualification, ClgorschName, PassingYear, Stream, CGPA, Percentage)
              VALUES(:uid, :quali, :sorcname, :yop, :stream, :cgpa, :per)";
      $query = $dbh->prepare($sql);
      $query->execute([
        ':uid' => $uid,
        ':quali' => $quali,
        ':sorcname' => $sorcname,
        ':yop' => $yop,
        ':stream' => $stream,
        ':cgpa' => $cgpa,
        ':per' => $per
      ]);

      $LastInsertId = $dbh->lastInsertId();
      if ($LastInsertId > 0) {
        echo '<script>alert("Succès.")</script>';
        echo "<script>window.location.href ='my-profile.php'</script>";
      } else {
        echo '<script>alert("Erreur")</script>';
      }
    }
  }
?>


  <!DOCTYPE html>
  <html>

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Utilisateur | Détails de la formation</title>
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
      <!-- EN-TÊTE DÉBUT -->
      <?php require_once 'layouts/header.php'; ?>
      <!-- EN-TÊTE FIN -->

      <!-- BANNIÈRE INTERNE DÉBUT -->
      <section id="inner-banner" style="background:#e0e0e0; color: black";" class="welcome-banner" >
        <div class="container">
          <h1 style="color: black;">Détails de la formation</h1>
        </div>
      </section>
      <!-- BANNIÈRE INTERNE FIN -->

      <!-- CONTENU PRINCIPAL DÉBUT -->
      <div id="main">
        <!-- FORMULAIRE D’INSCRIPTION DÉBUT -->
        <form name="" enctype="multipart/form-data" method="post">
          <section class="resum-form padd-tb">
            <div class="container">

              <!-- Message de succès ou d'erreur -->
              <?php if (@$error) { ?><div class="errorWrap">
                  <strong>ERREUR</strong> : <?php echo htmlentities($error); ?>
                </div><?php } ?>

              <?php if (@$msg) { ?><div class="succMsg">
                  <strong>Succès</strong> : <?php echo htmlentities($msg); ?>
                </div><?php } ?>

              <div class="row">
                <div>
                  <div class="col-md-6 col-sm-6">
                    <label>Diplôme </label>
                    <select name="qualification" required class="form-control">
                      <option value="">Choisissez un diplôme</option>
                      <option value="10th std">Brevet (10e année)</option>
                      <option value="12th std">Baccalauréat (12e année)</option>
                      <option value="Graduation">Licence</option>
                      <option value="Post Graduation">Master</option>
                      <option value="Others">Autres</option>
                    </select>
                  </div>

                  <div class="col-md-6 col-sm-6">
                    <label>Nom de l'école / université</label>
                    <input type="text" name="schorclgname" required autocomplete="off" class="form-control">
                  </div>

                  <div class="col-md-6 col-sm-6">
                    <label>Année d’obtention du diplôme</label>
                    <input type="text" name="yop" required autocomplete="off" class="form-control" pattern="[0-9]+" maxlength="4">

                    <label>Filière (si applicable)</label>
                    <input type="text" name="stream" autocomplete="off" class="form-control">
                  </div>

                  <div class="col-md-6 col-sm-6">
                    <label>Pourcentage (si applicable)</label>
                    <input type="text" name="percentage" autocomplete="off" class="form-control" maxlength="5">
                  </div>

                  <div class="col-md-6 col-sm-6">
                    <label>Moyenne (CGPA)</label>
                    <input type="text" name="cgpa" required autocomplete="off" class="form-control" maxlength="2">
                  </div>
                </div>

                <div class="col-md-12">
                  <div class="btn-col">
                    <input style="background-color: green;" type="submit" name="submit" value="Ajouter">
                  </div>
                </div>
              </div>
            </div>
          </section>
        </form>
        <!-- FORMULAIRE D’INSCRIPTION FIN -->
      </div>
      <!-- CONTENU PRINCIPAL FIN -->

      <!-- PIED DE PAGE DÉBUT -->
      <?php require_once 'layouts/footer.php'; ?>
      <!-- PIED DE PAGE FIN -->

    </div>

    <!-- Scripts -->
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