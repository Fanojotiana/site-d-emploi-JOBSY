<?php
session_start();

require_once 'function/config.php';
error_reporting(0);

if (strlen($_SESSION['jsid']) == 0) {
  header('location:emp-login.php');
} else {
  if (isset($_POST['update'])) {
    // resume
    $img = $_FILES["image"]["name"];
    $uid = $_SESSION['jsid'];
    $resume = $_FILES["resume"]["name"];
    // Extension image 
    $extension = substr($resume, strlen($resume) - 4, strlen($resume));
    // allowed extensions
    $allowed_extensions = array(".pdf", "docx", ".doc");

    if (!in_array($extension, $allowed_extensions)) {
      echo "<script>alert('Format invalide. Seulement jpg / jpeg/ png /gif format autorisé');</script>";
    } else {
      //rename the image file
      $resumename = md5($resume) . time() . $extension;
      // Code for move image into directory
      move_uploaded_file($_FILES["resume"]["tmp_name"], "CV_candidat/" . $resumename);

      $sql = "UPDATE tbljobseekers SET Resume = :resumename WHERE id = :uid";
      $query = $dbh->prepare($sql);
      $query->execute([
        ':uid' => $uid,
        ':resumename' => $resumename
      ]);


      echo '<script>alert("Succès")</script>';
      echo "<script>window.location.href ='profile.php'</script>";
    }
  }
?>

  <!DOCTYPE html>
  <html>

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Candidat | Mise à jour </title>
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
      <section id="inner-banner">

        <div class="container">

          <h1>Mise à jour du CV</h1>

        </div>

      </section>

      <!--INNER BANNER END-->



      <!--MAIN START-->

      <div id="main">
        <!--Signup FORM START-->
        <form name="empsignup" enctype="multipart/form-data" method="post">
          <section class="resum-form padd-tb">

            <div class="container">
              <!--Success and error message -->
              <?php if (@$error) { ?><div class="errorWrap">
                  <strong>ERREUR</strong> : <?php echo htmlentities($error); ?>
                </div><?php } ?>

              <?php if (@$msg) { ?><div class="succMsg">
                  <strong>SUCCES</strong> : <?php echo htmlentities($msg); ?>
                </div><?php } ?>

              <div class="row">
                <?php
                //Getting Employer Id
                $uid = $_SESSION['jsid'];

                $sql = "SELECT * FROM tbljobseekers WHERE id = :uid";
                $query = $dbh->prepare($sql);
                $query->execute([
                  ':uid' => $uid
                ]);
                $results = $query->fetchAll(PDO::FETCH_OBJ);

                if ($query->rowCount() > 0) {
                  foreach ($results as $result) {


                ?>
                    <div class="col-md-6 col-sm-6">
                      <!-- <h3>CV actuel</h3> -->
                      <h4>Cliquer ici pour voir votre CV actuel</h4>
                      <a href="CV_candidat/<?php echo $result->Resume; ?>" target="_blank"><img src="images/resume.png" title="Click Here for View Resume" align="center"></a>

                    </div>


                    <div class="col-md-6 col-sm-12">
                      <label>Mettre à jour</label>
                      <div class="upload-box">
                        <div class="hold">
                          <input type="file" name="resume" required>
                          </span>
                        </div>
                      </div>
                    </div>


                <?php
                  }
                }
                ?>

                <div class="col-md-12">

                  <div class="btn-col">

                    <input style="background-color: green;" type="submit" name="update" value="Mettre à jour">

                  </div>

                </div>

              </div>



            </div>

          </section>
        </form>
        <!--RESUME FORM END-->

      </div>

      <!--MAIN END-->



      <!--FOOTER START-->

      <?php 'layouts/footer.php'; ?>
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