<?php
session_start();
error_reporting(0);

include 'function/config.php';
?>
<!DOCTYPE html>

<html>

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>JobSy</title>
  <link rel="icon" type="image/x-icon" href="images/3.jpeg">

  <!--CUSTOM CSS-->

  <link href="css/custom.css" rel="stylesheet" type="text/css">
  <!-- <link href="AnimationLoader/css/style.css" rel="stylesheet" type="text/css"> -->

  <!--BOOTSTRAP CSS-->

  <link href="css/bootstrap.css" rel="stylesheet" type="text/css">

  <!--COLOR CSS-->

  <link href="css/color.css" rel="stylesheet" type="text/css">

  <!--RESPONSIVE CSS-->

  <link href="css/responsive.css" rel="stylesheet" type="text/css">

  <!--OWL CAROUSEL CSS-->

  <link href="css/owl.carousel.css" rel="stylesheet" type="text/css">

  <!--FONTAWESOME CSS-->

  <link href="css/all.min.css" rel="stylesheet" type="text/css">
  <link href="css/font-awesome.min.css" rel="stylesheet" type="text/css">

  <!--SCROLL FOR SIDEBAR NAVIGATION-->

  <link href="css/jquery.mCustomScrollbar.css" rel="stylesheet" type="text/css">

  <!-- AOS -->
  <link href="css/aos.css" rel="stylesheet" type="text/css">





  <!--GOOGLE FONTS-->

  <link href='https://fonts.googleapis.com/css?family=Roboto:400,300,300italic,500,700,900' rel='stylesheet' type='text/css'>

  <!--[if lt IE 9]>

      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>

      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>

    <![endif]-->

</head>



<body class="theme-style-1">

  <!-- Animation de chargement -->
  <div class="loader">
    <div class="box">
      <span style="--i:1"></span>
      <span style="--i:2"></span>
      <span style="--i:3"></span>
      <span style="--i:4"></span>
      <span style="--i:5"></span>
    </div>
  </div>

  <!-- Contenu principal de la page -->







  <!--HEADER START-->
  <?php require_once 'layouts/header.php'; ?>
  <!--HEADER END-->

  <!--WRAPPER START-->
  <div id="wrapper">




    <!--BANNER START-->

    <div class="banner-outer">

      <div id="banner" class="element"> </div>

      <div class="caption">

        <div class="holder">

          <h1 data-aos="flip-down" data-aos-delay="500" data-aos-duration="1000" data-i18n="slogan">Trouvez un emploi que vous desirez !</h1>

          <form action="job-search.php" method="post">

            <div class="container">

              <div class="row1">

                <div class="col-md-5 col-sm-5">

                  <input type="text" placeholder="Entrer le nom de l'emploi" name="jobtitle" required>

                </div>
                <div class="col-md-5 col-sm-5">

                  <input type="text" placeholder="Nom de l'entreprise" name="company">

                </div>

                <div class="col-md-2 col-sm-2">

                  <button type="submit" name="search"><i class="fa fa-search"></i></button>

                </div>

              </div>

            </div>

          </form>


          <?php if (strlen($_SESSION['jsid'] == 0)) { ?>
            <div class="btn-row"> <a href="sign-up.php"><i class="fa fa-user"></i>Candidats</a> <a href="employers/emp-login.php"><i class="fa fa-building-o"></i>Recruteurs</a> </div>
          <?php } ?>
        </div>

      </div>

      <div class="browse-job-section">


      </div>

    </div>

    <!--BANNER END-->



    <!--MAIN START-->

    <div id="main">

      <!--POPULAR JOB CATEGORIES START-->

      <section class="popular-categories ">

        <div class="container">

          <div class="clearfix">

            <h2 data-aos="slide-left" data-aos-delay="200" data-aos-duration="2000" style="display: flex; align-items: center; justify-content: center; width: 100%; ">Explorer par catégorie </h2>

            <!-- <a href="#" class="btn-style-1">&nbsp;</a> -->
          </div>

          <div class="row">
            <?php
            $sql = "SELECT jobCategory,count(jobId) as totaljobs from tbljobs where isActive='1' group by jobCategory";
            $query = $dbh->prepare($sql);
            $query->execute();
            $results = $query->fetchAll(PDO::FETCH_OBJ);

            foreach ($results as $row) {               ?>
              <div class="services-container" data-aos="fade-up" data-aos-delay="100" data-aos-duration="2000">

                <div class="services-box">
                  <i class="fa fa-globe"></i>
                  <!-- <img src="images/jobs.jpg" alt="img" width="68" height="68"> -->

                  <strong><?php echo htmlentities($row->totaljobs); ?></strong>

                  <a class="btn" href="view-categorywise-job.php?viewid=<?php echo htmlentities($row->jobCategory); ?>"><?php echo htmlentities($row->jobCategory); ?></a>



                </div>

              </div>
            <?php } ?>



          </div>

        </div>

      </section>

      <!--POPULAR JOB CATEGORIES END-->



      <!--RECENT JOB SECTION START-->

      <section class="recent-row padd-tb">

        <div class="container">

          <div class="row2">

            <div class="col-md-12 col-sm-8">

              <div id="content-area">

                <h2 data-aos="slide-left" data-aos-delay="100" data-aos-duration="2000" style="align-items: center; width: 100%; justify-content: center; display: flex;">Liste des emplois</h2>

                <ul id="myList" data-aos="slide-right" data-aos-delay="100" data-aos-duration="2000">

                  <li>
                    <?php
                    if (isset($_GET['page_no']) && $_GET['page_no'] != "") {
                      $page_no = $_GET['page_no'];
                    } else {
                      $page_no = 1;
                    }
                    // Formula for pagination
                    $no_of_records_per_page = 10;
                    $offset = ($page_no - 1) * $no_of_records_per_page;
                    $previous_page = $page_no - 1;
                    $next_page = $page_no + 1;
                    $adjacents = "2";
                    $ret = "SELECT jobId FROM tbljobs where isActive='1'";
                    $query1 = $dbh->prepare($ret);
                    $query1->execute();
                    $results1 = $query1->fetchAll(PDO::FETCH_OBJ);
                    $total_rows = $query1->rowCount();
                    $total_no_of_pages = ceil($total_rows / $no_of_records_per_page);
                    $second_last = $total_no_of_pages - 1; // total page minus 1
                    $sql = "SELECT tbljobs.*,tblemployers.CompnayLogo,tblemployers.CompnayName from tbljobs join tblemployers on tblemployers.id=tbljobs.employerId where isActive='1' order by jobId desc LIMIT $offset, $no_of_records_per_page";
                    $query = $dbh->prepare($sql);
                    $query->execute();
                    $results = $query->fetchAll(PDO::FETCH_OBJ);

                    $cnt = 1;
                    if ($query->rowCount() > 0) {
                      foreach ($results as $row) {               ?>
                        <div class="box">

                          <div class="thumb"><a href="jobs-details.php?jid=<?php echo ($row->jobId); ?>"><img src="employers/employerslogo/<?php echo $row->CompnayLogo; ?>" width="100" height="100"></a></div>

                          <div class="text-col">

                            <h4><a href="jobs-details.php?jid=<?php echo ($row->jobId); ?>"><?php echo htmlentities($row->jobTitle); ?></a></h4>

                            <p><?php echo htmlentities($row->CompnayName); ?></p>

                            <a href="jobs-details.php?jid=<?php echo ($row->jobId); ?>" class="text"><i class="fa fa-map-marker"></i><?php echo htmlentities($row->jobLocation); ?></a> <a href="#" class="text"><i class="fa fa-calendar"></i><?php echo htmlentities($row->postinDate); ?> </a>
                          </div>

                          <strong class="price"><i class="fa fa-money"></i>$<?php echo htmlentities($row->salaryPackage); ?></strong>
                          <?php
                          $jobTypeFr = "";
                          switch ($row->jobType) {
                            case "Full Time":
                              $jobTypeFr = "Temps plein";
                              $btnColor = "btn-color-2";
                              break;
                            case "Part Time":
                              $jobTypeFr = "Temps partiel";
                              $btnColor = "btn-color-1";
                              break;
                            case "Freelance":
                              $jobTypeFr = "Freelance";
                              $btnColor = "btn-color-3";
                              break;
                            case "Contract":
                              $jobTypeFr = "Contrat";
                              $btnColor = "btn-color-4";
                              break;
                            case "Internship":
                              $jobTypeFr = "Stage";
                              $btnColor = "btn-color-2";
                              break;
                            case "Temporary":
                              $jobTypeFr = "Temporaire";
                              $btnColor = "btn-color-3";
                              break;
                            default:
                              $jobTypeFr = htmlentities($row->jobType);
                              $btnColor = "btn-color-1";
                          }
                          ?>
                          <a href="jobs-details.php?jid=<?php echo ($row->jobId); ?>" class="btn-1 <?php echo $btnColor; ?> ripple"><?php echo $jobTypeFr; ?></a>
                        </div>

                  </li>

              <?php $cnt = $cnt + 1;
                      }
                    } ?>


                </ul>

                <div align="left">
                  <ul class="pagination">

                    <li <?php if ($page_no <= 1) {
                          echo "class='disabled'";
                        } ?>>
                      <a <?php if ($page_no > 1) {
                            echo "href='?page_no=$previous_page'";
                          } ?>>Précédent</a>
                    </li>

                    <?php
                    if ($total_no_of_pages <= 10) {
                      for ($counter = 1; $counter <= $total_no_of_pages; $counter++) {
                        if ($counter == $page_no) {
                          echo "<li class='active'><a>$counter</a></li>";
                        } else {
                          echo "<li><a href='?page_no=$counter'>$counter</a></li>";
                        }
                      }
                    } elseif ($total_no_of_pages > 10) {

                      if ($page_no <= 4) {
                        for ($counter = 1; $counter < 8; $counter++) {
                          if ($counter == $page_no) {
                            echo "<li class='active'><a>$counter</a></li>";
                          } else {
                            echo "<li><a href='?page_no=$counter'>$counter</a></li>";
                          }
                        }
                        echo "<li><a>...</a></li>";
                        echo "<li><a href='?page_no=$second_last'>$second_last</a></li>";
                        echo "<li><a href='?page_no=$total_no_of_pages'>$total_no_of_pages</a></li>";
                      } elseif ($page_no > 4 && $page_no < $total_no_of_pages - 4) {
                        echo "<li><a href='?page_no=1'>1</a></li>";
                        echo "<li><a href='?page_no=2'>2</a></li>";
                        echo "<li><a>...</a></li>";
                        for ($counter = $page_no - $adjacents; $counter <= $page_no + $adjacents; $counter++) {
                          if ($counter == $page_no) {
                            echo "<li class='active'><a>$counter</a></li>";
                          } else {
                            echo "<li><a href='?page_no=$counter'>$counter</a></li>";
                          }
                        }
                        echo "<li><a>...</a></li>";
                        echo "<li><a href='?page_no=$second_last'>$second_last</a></li>";
                        echo "<li><a href='?page_no=$total_no_of_pages'>$total_no_of_pages</a></li>";
                      } else {
                        echo "<li><a href='?page_no=1'>1</a></li>";
                        echo "<li><a href='?page_no=2'>2</a></li>";
                        echo "<li><a>...</a></li>";

                        for ($counter = $total_no_of_pages - 6; $counter <= $total_no_of_pages; $counter++) {
                          if ($counter == $page_no) {
                            echo "<li class='active'><a>$counter</a></li>";
                          } else {
                            echo "<li><a href='?page_no=$counter'>$counter</a></li>";
                          }
                        }
                      }
                    }
                    ?>

                    <li <?php if ($page_no >= $total_no_of_pages) {
                          echo "class='disabled'";
                        } ?>>
                      <a <?php if ($page_no < $total_no_of_pages) {
                            echo "href='?page_no=$next_page'";
                          } ?>>Suivant</a>
                    </li>
                    <?php if ($page_no < $total_no_of_pages) {
                      echo "<li><a href='?page_no=$total_no_of_pages'>Dernière &rsaquo;&rsaquo;</a></li>";
                    } ?>
                  </ul>
                </div>

              </div>

            </div>



          </div>

        </div>

      </section>

      <!--RECENT JOB SECTION END-->



      <!--CALL TO ACTION SECTION START-->

      <section class="parallax">
        <p>C'est l'heure</p>
        <span>Partez à l'aventure</span>


        <div>

          <button style="width: 100%; padding: 10px 10px 10px 10px; border-radius: 8px;"><a font-size: 1.5rem;" href="sign-up.php" class="btn-get">Enregistrez-vous &amp; profitez </a></button>
        </div>
      </section>


      <!--CALL TO ACTION SECTION END-->









    </div>

    <!--MAIN END-->



    <!--FOOTER START-->
    <?php require_once 'layouts/footer.php'; ?>
    <!--FOOTER END-->

  </div>



  <!-- DOM&BOM -->

  <div class="filter">
    <div class="nav"></div>
  </div>


  <!-- DOM&BOM END -->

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

  <!--CUSTOM JS-->

  <script src="js/custom.js"></script>
  <script src="js/aos.js"></script>
  <script>
    AOS.init();
  </script>
  <script src="AnimationLoader/js/main.js"></script>
  <script>
    window.addEventListener('load', () => {
      document.querySelector('.loader').style.display = 'none';
    });
  </script>
  <script src="js/dom&bom.js"></script>

</body>

</html>