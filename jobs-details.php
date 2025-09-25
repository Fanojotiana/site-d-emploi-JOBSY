<?php
session_start();
error_reporting(0);

require_once 'function/config.php';


if (isset($_GET['ajid'])) {
  $jobid = $_GET['ajid'];
  $userid = $_SESSION['jsid'];
  $sql = "SELECT ID FROM tblapplyjob WHERE UserId = :uid AND JobId = :jobid";
  $query = $dbh->prepare($sql);
  $query->execute([':uid' => $userid, ':jobid' => $jobid]);
  $results = $query->fetchAll(PDO::FETCH_OBJ);

  if ($query->rowCount() > 0) {
    echo "<script>alert('J'ai déjà postulé pour cet emploi');</script>";
    echo "<script>window.location.href ='index.php'</script>";
  } else {
    $sql = "INSERT INTO tblapplyjob(UserId, JobId) VALUES(:uid, :jobid)";
    $query = $dbh->prepare($sql);
    $query->execute([':uid' => $userid, ':jobid' => $jobid]);

    $LastInsertId = $dbh->lastInsertId();
    if ($LastInsertId > 0) {
      echo '<script>alert("Succès")</script>';
      echo "<script>window.location.href ='index.php'</script>";
    } else {
      echo '<script>alert("Erreur. Recommencez")</script>';
    }
  }
}
?>
<!DOCTYPE html>

<html>

<head>

  <meta charset="utf-8">

  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>JobSy - Job Detail</title>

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

    <section id="inner-banner" style="background:#e0e0e0; color: black" ; class="welcome-banner">

      <div class="container">

        <h1 style="color: black;">Details de l'emploi</h1>

      </div>

    </section>

    <!--INNER BANNER END-->



    <!--MAIN START-->

    <div id="main">

      <!--RECENT JOB SECTION START-->

      <section class="recent-row padd-tb job-detail">

        <div class="container">

          <div class="row">

            <div class="col-md-9 col-sm-8">

              <div id="content-area">

                <div class="box">
                  <?php
                  $jid = $_GET['jid'];
                  $sql = "SELECT tbljobs.*, tblemployers.* 
        FROM tbljobs 
        JOIN tblemployers ON tblemployers.id = tbljobs.employerId 
        WHERE tbljobs.jobId = :jid";

                  $query = $dbh->prepare($sql);
                  $query->execute([':jid' => $jid]);
                  $results = $query->fetchAll(PDO::FETCH_OBJ);


                  $cnt = 1;
                  if ($query->rowCount() > 0) {
                    foreach ($results as $row) {               ?>
                      <div class="thumb"><img src="employers/employerslogo/<?php echo $row->CompnayLogo; ?>" width="100" height="100" alt="img"></div>

                      <div class="text-col">

                        <h2><a href="#"><?php echo htmlentities($row->jobTitle); ?></a></h2>

                        <p><?php echo htmlentities($row->CompnayName); ?> <em><a href="index.php">(Voir tous les emplois)</a></em></p>

                        <a href="#" class="text"><i class="fa fa-map-marker"></i><?php echo htmlentities($row->jobLocation); ?></a> <a href="#" class="text"><i class="fa fa-calendar"></i><?php echo htmlentities($row->postinDate); ?> </a> <strong class="price"><i class="fa fa-money"></i>$<?php echo htmlentities($row->salaryPackage); ?></strong>

                        <div class="clearfix"> <a href="#" class="btn-freelance"><?php echo htmlentities($row->jobType); ?></a>
                          <?php if ($_SESSION['jsid'] == "") { ?>
                            <a href="sign-up.php" class="btn-style-1">Appliquer</a>
                          <?php } else { ?>
                            <a href="jobs-details.php?ajid=<?php echo ($row->jobId); ?>" class="btn-style-1">Appliquer</a>

                          <?php } ?>

                        </div>


                      </div>

                      <div class="clearfix">

                        <h4>Aperçu</h4>

                        <p><?php echo ($row->CompnayDescription); ?>.</p>

                        <h4>Expérience requise</h4>

                        <p><?php echo ($row->experience); ?> yrs</p>
                        <h4>Compétences requises</h4>
                        <p><?php echo ($row->skillsRequired); ?></p>
                        <h4>Lieu</h4>

                        <p> <?php echo ($row->jobLocation); ?></p>
                        <h4>Salaire</h4>

                        <p>$ <?php echo ($row->salaryPackage); ?></p>
                        <h4>Date de postulation de l'emploi</h4>

                        <p> <?php echo ($row->postinDate); ?></p>
                        <?php if ($_SESSION['jsid'] == "") { ?>
                          <a href="sign-up.php" class="btn-style-1 style-big">Postulez à cet emploi maintenant<< /a>
                            <?php } else { ?>
                              <a href="jobs-details.php?ajid=<?php echo ($row->jobId); ?>" class="btn-style-1 style-big" style="background-color:green; ">Appliquer pour cet emploi</a>
                            <?php } ?>
                      </div>

                </div>
            <?php $cnt = $cnt + 1;
                    }
                  } ?>
              </div>

            </div>

            <div class="col-md-3 col-sm-4">

              <aside>

                <div class="sidebar">

                  <h2>Détails de l'entreprise</h2>

                  <div class="box">
                    <?php
                    $jid = $_GET['jid'];
                    $sql = "SELECT tbljobs.*, tblemployers.* 
        FROM tbljobs 
        JOIN tblemployers ON tblemployers.id = tbljobs.employerId 
        WHERE tbljobs.jobId = :jid";

                    $query = $dbh->prepare($sql);
                    $query->execute([':jid' => $jid]);
                    $results = $query->fetchAll(PDO::FETCH_OBJ);

                    $cnt = 1;
                    if ($query->rowCount() > 0) {
                      foreach ($results as $row) {               ?>
                        <div class="thumb"> <img src="employers/employerslogo/<?php echo $row->CompnayLogo; ?>" width="100" height="100">

                        </div>

                        <div class="text-box">

                          <h4 style="color: blue;"><?php echo htmlentities($row->CompnayName); ?></h4>

                          <p><?php echo substr($row->CompnayDescription, 40); ?>


                          </p>

                          <strong>Industrie</strong>

                          <p><?php echo htmlentities($row->industry); ?></p>



                          <strong>Type d'entité commerciale</strong>

                          <p><?php echo htmlentities($row->typeBusinessEntity); ?></p>



                          <strong>Établi en</strong>

                          <p><?php echo htmlentities($row->establishedIn); ?></p>



                          <strong>Nombre d'employés</strong>

                          <p><?php echo htmlentities($row->noOfEmployee); ?></p>



                          <strong>Lieu</strong>

                          <p><?php echo htmlentities($row->lcation); ?> </p>
                        </div>

                  </div>
              <?php $cnt = $cnt + 1;
                      }
                    } ?>
                </div>

              </aside>

            </div>

          </div>

        </div>

      </section>

      <!--RECENT JOB SECTION END-->



      <!--MAIN END-->



      <!--FOOTER START-->

      <?php require_once 'layouts/footer.php'; ?>

    </div>

    <!--WRAPPER END-->



    <!--jQuery START-->

    <!--JQUERY MIN JS-->

    <script src="js/jquery-1.11.3.min.js"></script>

    <!--BOOTSTRAP JS-->

    <script src="js/bootstrap.min.js"></script>

    <!--OWL CAROUSEL JS-->

    <script src="js/owl.carousel.min.js"></script>

    <!--BANNER ZOOM OUT IN-->

    <script src="js/jquery.velocity.min.js"></script>

    <script src="js/jquery.kenburnsy.js"></script>

    <!--SCROLL FOR SIDEBAR NAVIGATION-->

    <script src="js/jquery.mCustomScrollbar.concat.min.js"></script>

    <!--FOR CHECKBOX-->

    <script src="js/form.js"></script>

    <!--CUSTOM JS-->

    <script src="js/custom.js"></script>

</body>

</html>