<?php
session_start();
//Database 
require_once 'function/config.php';
//error_reporting(0);
//verifying Session
if (strlen($_SESSION['jsid']) == 0) {
  header('location:logout.php');
} else {
  if (isset($_POST['update'])) {
    //Getting Post Values
    $FullName = $_POST['fname'];
    $aboutme = $_POST['aboutme'];
    $skills = $_POST['skills'];
    //Getting User Id
    $uid = $_SESSION['jsid'];

    $sql = "UPDATE tbljobseekers SET FullName = :fname, AboutMe = :aboutme, Skills = :skills WHERE id = :uid";
    $query = $dbh->prepare($sql);
    $query->execute([
      ':fname' => $FullName,
      ':aboutme' => $aboutme,
      ':skills' => $skills,
      ':uid' => $uid
    ]);


    echo '<script>alert("Mise à jour avec succès")</script>';
    echo "<script>window.location.href ='profile.php'</script>";
  }
?>

  <!DOCTYPE html>
  <html>

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Candidat | Mise à jour</title>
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

          <h1 style="color: black;">Modification du profil</h1>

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
                  <strong>ERROR</strong> : <?php echo htmlentities($error); ?>
                </div><?php } ?>

              <?php if (@$msg) { ?><div class="succMsg">
                  <strong>Success</strong> : <?php echo htmlentities($msg); ?>
                </div><?php } ?>

              <div class="row">
                <?php
                //maka ID  candidat
                $uid = $_SESSION['jsid'];
                // maka ilay job
                $sql = "SELECT * FROM tbljobseekers WHERE id = :uid";
                $query = $dbh->prepare($sql);
                $query->execute([':uid' => $uid]);
                $results = $query->fetchAll(PDO::FETCH_OBJ);

                if ($query->rowCount() > 0) {
                  foreach ($results as $result) {


                ?>


                    <div>
                      <div class="col-md-6 col-sm-6">
                        <label>Nom complet</label>
                        <input type="text" class="form-control" name="fname" placeholder="Full Name" required autocomplete="off" value="<?php echo htmlentities($result->FullName) ?>" />
                      </div>

                      <div class="col-md-6 col-sm-6">
                        <label>Email</label>
                        <input type="email" class="form-control" name="emailid" readonly="true" autocomplete="off" value="<?php echo htmlentities($result->EmailId) ?>">
                      </div>

                      <div class="col-md-6 col-sm-6">
                        <label>Téléphone</label>
                        <input type="text" class="form-control" name="contactnumber" autocomplete="off" value="<?php echo htmlentities($result->ContactNumber) ?>" readonly="true">
                        <label>Résumé</label>
                        <img src="images/pdf.png" title="Click Here for View Resume"><a href="CV_candidat/<?php echo $result->Resume; ?>" target="_blank">Cliquez ici </a> |
                        <a href="resume.php?updateid=<?php echo $result->id; ?>"> Mettre à jour</a>
                        <hr />

                        <br>
                        <?php if ($result->ProfilePic != ""): ?>
                          <img src="images/<?php echo $result->ProfilePic; ?>" width="100" height="100" value="<?php echo $result->ProfilePic; ?>">
                          <br />
                        <?php endif; ?>
                        <p style="padding-top: 20px;"><a href="change-profilepics.php">Changer la photo de profil</a></p>
                      </div>

                      <div class="col-md-6 col-sm-6">

                        <label>Date d'enregistrement</label>
                        <input type="text" class="form-control" name="regdate" readonly="true" autocomplete="off" value="<?php echo htmlentities($result->RegDate) ?>">
                      </div>

                      <div class="col-md-6 col-sm-6">
                        <label>A propos</label>
                        <input type="text" class="form-control" name="aboutme" required="true" autocomplete="off" value="<?php echo htmlentities($result->AboutMe) ?>">
                      </div>
                      <div class="col-md-6 col-sm-6">
                        <label>Compétences</label>
                        <input type="text" class="form-control" name="skills" placeholder="PHP,PDO,HTML etc" autocomplete="off" value="<?php echo htmlentities($result->Skills) ?>" class="form-control">
                      </div>
                    </div>
                <?php
                  }
                }
                ?>


                <div>

                  <input style="background-color: green;" type="submit" name="update" value="Mettre à jour">

                </div>



              </div>



            </div>

          </section>
        </form>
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