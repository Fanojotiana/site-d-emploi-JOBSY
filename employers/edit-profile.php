<?php
session_start();
//Database Configuration File
include('includes/config.php');
//error_reporting(0);
//verifying Session
if (strlen($_SESSION['emplogin']) == 0) {
  header('location:emp-login.php');
} else {
  if (isset($_POST['update'])) {
    //Getting Post Values
    $conrnper = $_POST['concernperson'];
    $emaill = $_POST['emailid'];
    $cmpnyname = $_POST['companyname'];
    $tagline = $_POST['tagline'];
    $description = $_POST['description'];
    $website = $_POST['website'];
    $nemp = $_POST['noofempl'];
    $industry = $_POST['industry'];
    $bentity = $_POST['typebusinessentity'];
    $location = $_POST['location'];
    $estin = $_POST['estin'];
    //Getting Employer Id
    $empid = $_SESSION['emplogin'];

    $sql = "UPDATE tblemployers 
        SET ConcernPerson = :conrnper,
            CompnayName = :cmpnyname,
            CompanyTagline = :tagline,
            CompnayDescription = :description,
            CompanyUrl = :website,
            noOfEmployee = :nemp,
            industry = :industry,
            typeBusinessEntity = :bentity,
            lcation = :location,
            establishedIn = :estin 
        WHERE id = :eid";

    $query = $dbh->prepare($sql);
    $query->execute([
      ':conrnper'   => $conrnper,
      ':cmpnyname'  => $cmpnyname,
      ':tagline'    => $tagline,
      ':description' => $description,
      ':website'    => $website,
      ':nemp'       => $nemp,
      ':industry'   => $industry,
      ':bentity'    => $bentity,
      ':location'   => $location,
      ':estin'      => $estin,
      ':eid'        => $empid
    ]);


    $msg = "Succès!";
  }
?>

  <!DOCTYPE html>
  <html>

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Recruteur | Mise à jour</title>
    <link href="../css/custom.css" rel="stylesheet" type="text/css">
    <link href="../css/bootstrap.css" rel="stylesheet" type="text/css">
    <link href="../css/color.css" rel="stylesheet" type="text/css">
    <link href="../css/responsive.css" rel="stylesheet" type="text/css">
    <link href="../css/owl.carousel.css" rel="stylesheet" type="text/css">
    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <link href="../css/editor.css" type="text/css" rel="stylesheet" />
    <link href="../css/jquery.mCustomScrollbar.css" rel="stylesheet" type="text/css">
    <link href='https://fonts.googleapis.com/css?family=Roboto:400,300,300italic,500,700,900' rel='stylesheet' type='text/css'>
    <script src="http://js.nicedit.com/nicEdit-latest.js" type="text/javascript"></script>
    <script type="text/javascript">
      bkLib.onDomLoaded(nicEditors.allTextAreas);
    </script>
  </head>

  <body class="theme-style-1">
    <div id="wrapper">
      <!--HEADER START-->
      <?php include('includes/header.php'); ?>
      <!--HEADER END-->


      <!--INNER BANNER START-->
      <section id="inner-banner" style="background:#e0e0e0; color: black" ;" class="welcome-banner">

        <div class="container">

          <h1 style="color: black;">Details du recruteur</h1>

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
                  <strong>Succès</strong> : <?php echo htmlentities($msg); ?>
                </div><?php } ?>

              <div class="row">
                <?php
                //Getting Employer Id
                $empid = $_SESSION['emplogin'];
                // Fetching jobs
                $sql = "SELECT * FROM tblemployers WHERE id = :eid";
                $query = $dbh->prepare($sql);
                $query->execute([
                  ':eid' => $empid
                ]);

                $results = $query->fetchAll(PDO::FETCH_OBJ);
                if ($query->rowCount() > 0) {
                  foreach ($results as $result) {


                ?>


                    <div>
                      <div class="col-md-6 col-sm-6">
                        <label>Nom</label>
                        <input type="text" name="concernperson" placeholder="Nom..." required autocomplete="off" value="<?php echo htmlentities($result->ConcernPerson) ?>" />
                      </div>

                      <div class="col-md-6 col-sm-6">
                        <label>Email </label>
                        <input type="email" name="emailid" readonly autocomplete="off" value="<?php echo htmlentities($result->EmpEmail) ?>">
                      </div>

                      <div class="col-md-6 col-sm-6">
                        <label>Nom de l'entreprise</label>
                        <input type="text" name="companyname" placeholder="Entrer le nom de l'entreprise..." autocomplete="off" value="<?php echo htmlentities($result->CompnayName) ?>" required>
                      </div>

                      <div class="col-md-6 col-sm-6">
                        <label>Propos de l'entreprise</label>
                        <input type="text" name="tagline" placeholder="Propos de l'entreprise..." autocomplete="off" value="<?php echo htmlentities($result->CompanyTagline) ?>" required>
                      </div>

                      <div class="col-md-12">
                        <h4>Description</h4>
                        <div class="text-editor-box">
                          <textarea name="description" autocomplete="off" required><?php echo $result->CompnayDescription; ?></textarea>
                        </div>
                      </div>



                      <div class="col-md-6 col-sm-6">
                        <label>Site</label>
                        <input type="url" name="website" placeholder=" http://www.jobSy.com" autocomplete="off" value="<?php echo htmlentities($result->CompanyUrl) ?>">
                      </div>


                      <div class="col-md-6 col-sm-6">
                        <label>Nombre d'employés</label>
                        <input type="text" name="noofempl" placeholder="" autocomplete="off" value="<?php echo htmlentities($result->noOfEmployee) ?>">
                      </div>

                      <div class="col-md-6 col-sm-6">
                        <label>Industrie</label>
                        <input type="text" name="industry" placeholder="Insurance, E-commerce, Automobile" autocomplete="off" value="<?php echo htmlentities($result->industry) ?>">
                      </div>


                      <div class="col-md-6 col-sm-6">
                        <label>Type de business</label>
                        <input type="text" name="typebusinessentity" placeholder="" autocomplete="off" value="<?php echo htmlentities($result->typeBusinessEntity) ?>">
                      </div>

                      <div class="col-md-6 col-sm-6">
                        <label>Lieu</label>
                        <input type="text" name="location" placeholder="Antananarivo, Madagascar" autocomplete="off" value="<?php echo htmlentities($result->lcation) ?>">
                      </div>

                      <div class="col-md-6 col-sm-6">
                        <label>Etablie le</label>
                        <input type="text" name="estin" placeholder="14 Sept 2018, Antananarivo.." autocomplete="off" value="<?php echo htmlentities($result->establishedIn) ?>">
                      </div>


                      <div class="col-md-6 col-sm-6">
                        <label>Logo de l'entreprise</label>
                        <img src="employerslogo/<?php echo htmlentities($result->CompnayLogo) ?>" width="200"><br />
                        <a href="change-logo.php">Changer de Logo</a>
                      </div>

                    </div>
              </div>


          <?php
                  }
                }
          ?>

          <div class="col-md-12">

            <div class="btn-col">

              <input style="background-color: green;" type="submit" name="update" value="Modifier">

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

    <?php include('includes/footer.php'); ?>
    <!--FOOTER END-->

    </div>


    <script src="../js/jquery-1.11.3.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="../js/owl.carousel.min.js"></script>
    <script src="../js/jquery.velocity.min.js"></script>
    <script src="../js/jquery.kenburnsy.js"></script>
    <script src="../js/jquery.mCustomScrollbar.concat.min.js"></script>
    <script src="../js/editor.js"></script>
    <script src="../js/jquery.accordion.js"></script>
    <script src="../js/jquery.noconflict.js"></script>
    <script src="../js/theme-scripts.js"></script>
    <script src="../js/custom.js"></script>
  </body>

  </html>
<?php }
?>