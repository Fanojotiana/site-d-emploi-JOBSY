<?php
session_start();
//Database Configuration File
require_once 'function/config.php';
//error_reporting(0);
//verifying Session
if (strlen($_SESSION['jsid']) == 0) {
  header('location:logout.php');
} else { ?>
  <!DOCTYPE html>

  <html>

  <head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Candidat | Profil </title>

    <!--CUSTOM CSS-->

    <link href="css/custom.css" rel="stylesheet" type="text/css">

    <!--BOOTSTRAP CSS-->

    <link href="css/bootstrap.css" rel="stylesheet" type="text/css">

    <!--COLOR CSS-->

    <link href="css/color.css" rel="stylesheet" type="text/css">

    <!--RESPONSIVE CSS-->

    <link href="css/responsive.css" rel="stylesheet" type="text/css">

    <!--OWL CAROUSEL CSS-->

    <link href="css/owl.carousel.css" rel="stylesheet" type="text/css">

    <!--FONTAWESOME CSS-->

    <link href="css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <!--SCROLL FOR SIDEBAR NAVIGATION-->

    <link href="css/jquery.mCustomScrollbar.css" rel="stylesheet" type="text/css">

    <!--FAVICON ICON-->

    <link rel="stylesheet" href="css/aos.css">

    <!--GOOGLE FONTS-->

    <link href='https://fonts.googleapis.com/css?family=Roboto:400,300,300italic,500,700,900' rel='stylesheet' type='text/css'>

    <!--[if lt IE 9]>

      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>

      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>

    <![endif]-->

  </head>



  <body class="theme-style-1">

    <!--WRAPPER START-->

    <div id="wrapper">

      <!--HEADER START-->

      <?php require_once 'layouts/header.php'; ?>

      <!--HEADER END-->



      <!--INNER BANNER START-->

      <section id="inner-banner" style="background:#e0e0e0;" class="welcome-banner">

        <div class="container">

          <h1 class="fade-in-text" style="color: black;">Bienvenue <strong><?php echo htmlentities($_SESSION['jsfname']); ?></strong></h1>

        </div>

      </section>

      <!--INNER BANNER END-->



      <!--MAIN START-->

      <div id="main">

        <!--RECENT JOB SECTION START-->

        <section class="resumes-section padd-tb">

          <div class="container">

            <div class="row">

              <div class="col-md-12 col-sm-8">

                <div class="resumes-content">

                  <div class="box">

                    <div class="frame">
                      <?php
                      //Getting User Id
                      $jsid = $_SESSION['jsid'];
                      // Fetching User Details
                      $sql = "SELECT * FROM tbljobseekers WHERE id = :jid";
                      $query = $dbh->prepare($sql);
                      $query->execute([':jid' => $jsid]);
                      $results = $query->fetchAll(PDO::FETCH_OBJ);


                      foreach ($results as $result) {
                      ?><a href="#"> <?php if ($result->ProfilePic == ''): ?>
                            <img src="images/account.png" width="60" height="60">
                          <?php else: ?>
                            <img src="images/<?php echo $result->ProfilePic; ?>" width="100" height="100">
                          <?php endif; ?></a></div>




                    <div class="text-box">

                      <h2><a href="#"><?php echo htmlentities($_SESSION['jsfname']); ?></a></h2>


                      <h4>Date d'enregistrement: <?php echo htmlentities($result->RegDate); ?></h4>

                      <div class="clearfix"> <strong><i class="fa fa-envelope"></i><?php echo htmlentities($result->EmailId); ?></strong> <strong>
                          <i class="fa fa-phone"></i><a href="#"><?php echo htmlentities($result->ContactNumber); ?></a></strong> </div>

                      <div class="btn-row"> <a href="CV_candidat/<?php echo htmlentities($result->Resume); ?>" class="resume" target="_blank"><i class="fa fa-file-text-o"></i>CV</a> <a href="profile.php" class="login">Modification de profil</a><a href="ajout-education.php" class="login">Education</a><a href="ajout-experience.php" class="login">Ajout d'experience</a></div>

                    </div>


                  </div>

                  <div class="summary-box">

                    <h4>Mon propos</h4>

                    <p><?php echo htmlentities($result->AboutMe); ?>.</p>



                  </div>
                <?php } ?>
                <div class="summary-box">

                  <h4>Qualifications</h4>
                  <?php
                  //Getting User Id
                  $uid = $_SESSION['jsid'];
                  // Fetching User Education Details
                  $sql = "SELECT * FROM tbleducation WHERE UserID = :uid";
                  $query = $dbh->prepare($sql);
                  $query->execute([':uid' => $uid]);
                  $results = $query->fetchAll(PDO::FETCH_OBJ);

                  foreach ($results as $result) {
                  ?>
                    <div class="outer"> <strong class="title"><?php echo htmlentities($result->Qualification); ?></strong>

                      <div class="col"> <span><?php echo htmlentities($result->PassingYear); ?></span>

                        <p><strong style="color: blue">College/ Nom de l'école</strong>: <?php echo htmlentities($result->ClgorschName); ?></p>
                        <p><strong style="color: blue">Stream</strong>: <?php echo htmlentities($result->Stream); ?></p>
                        <p><strong style="color: blue">CGPA</strong>: <?php echo htmlentities($result->CGPA); ?></p>
                        <p><strong style="color: blue">Pourcentage</strong>: <?php
                                                                            if ($result->Percentage == '0'):
                                                                              echo 'NA';
                                                                            else:
                                                                              echo htmlentities($result->Percentage);
                                                                            endif;
                                                                            ?></p>
                      </div>

                    </div>



                  <?php } ?>
                </div>

                <div class="summary-box">

                  <h4>Experience</h4>
                  <?php
                  //Getting User Id
                  $uid = $_SESSION['jsid'];
                  // Fetching User Education Details
                  $sql = "SELECT * FROM tblexperience WHERE UserID = :uid";
                  $query = $dbh->prepare($sql);
                  $query->execute([':uid' => $uid]);
                  $results = $query->fetchAll(PDO::FETCH_OBJ);

                  foreach ($results as $result) {
                  ?>
                    <div class="outer"> <strong class="title"><?php echo htmlentities($result->Designation); ?> at <b>(<?php echo htmlentities($result->EmployerName); ?>)</b></strong>

                      <div class="col"> <span><?php echo htmlentities($result->FromDate); ?> - <?php echo htmlentities($result->ToDate); ?></span>

                        <p><strong style="color: blue">Type d'emploi: </strong>: <?php echo htmlentities($result->EmployementType); ?></p>
                        <p><strong style="color: blue">CTC: </strong>: <?php echo htmlentities($result->Ctc); ?>(per month)</p>
                        <!-- <p><strong style="color: blue">Skills: </strong>: <?php echo htmlentities($result->Skills); ?></p> -->

                      </div>

                    </div>




                  <?php } ?>
                </div>



                </div>

              </div>



            </div>

          </div>

        </section>

        <!--RECENT JOB SECTION END-->

      </div>

      <!--MAIN END-->



      <!--FOOTER START-->
      <?php require_once 'layouts/footer.php'; ?>

      <!--FOOTER END-->

    </div>

    <!--WRAPPER END-->
    <script src="js/aos.js"></script>

    <script>
      AOS.init();
    </script>


    <script src="js/jquery-1.11.3.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/jquery.velocity.min.js"></script>
    <script src="js/jquery.kenburnsy.js"></script>
    <script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
    <script src="js/form.js"></script>
    <script src="js/custom.js"></script>
  </body>

  </html>
<?php } ?>