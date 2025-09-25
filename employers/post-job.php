<?php
session_start();
//Database Configuration File
include('includes/config.php');
error_reporting(0);
//verifying Session
if (strlen($_SESSION['emplogin']) == 0) {
  header('location:emp-login.php');
} else {

  //Genrating CSRF Token
  if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
  }

  if (isset($_POST['submit'])) {

    //Verifying CSRF Token
    if (!empty($_POST['csrftoken'])) {
      if (hash_equals($_SESSION['token'], $_POST['csrftoken'])) {

        $empid = $_SESSION['emplogin'];
        //Getting Post Values
        $category = $_POST['category'];
        $jontitle = $_POST['jobtitle'];
        $jobtype = $_POST['jobtype'];
        $salpackg = $_POST['salarypackage'];
        $skills = $_POST['skills'];
        $exprnce = $_POST['experience'];
        $joblocation = $_POST['joblocation'];
        $jobdesc = $_POST['description'];
        $jed = $_POST['jed'];
        $isactive = 1;



        $sql = "INSERT INTO tbljobs(employerId,jobCategory,jobTitle,jobType,salaryPackage,skillsRequired,experience,jobLocation,jobDescription,JobExpdate,isActive) 
        VALUES(:empid,:category,:jontitle,:jobtype,:salpackg,:skills,:exprnce,:joblocation,:jobdesc,:jed,:isactive)";

        $query = $dbh->prepare($sql);

        $query->execute([
          ':empid' => $empid,
          ':category' => $category,
          ':jontitle' => $jontitle,
          ':jobtype' => $jobtype,
          ':salpackg' => $salpackg,
          ':skills' => $skills,
          ':exprnce' => $exprnce,
          ':joblocation' => $joblocation,
          ':jobdesc' => $jobdesc,
          ':jed' => $jed,
          ':isactive' => $isactive,
        ]);

        $lastInsertId = $dbh->lastInsertId();
        if ($lastInsertId) {
          $msg = "Publié avec succès";
          unset($_SESSION['token']);
        } else {
          $error = "Erreur, recommencer s'il vous plait !";
        }
      }
    }
  }

?>

  <!DOCTYPE html>
  <html>

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Recruteurs | Ajout d'emploi</title>
    <link href="../css/custom.css" rel="stylesheet" type="text/css">
    <link href="../css/bootstrap.css" rel="stylesheet" type="text/css">
    <link href="../css/color.css" rel="stylesheet" type="text/css">
    <link href="../css/responsive.css" rel="stylesheet" type="text/css">
    <link href="../css/owl.carousel.css" rel="stylesheet" type="text/css">
    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <link href="../css/editor.css" type="text/css" rel="stylesheet" />
    <link href="../css/jquery.mCustomScrollbar.css" rel="stylesheet" type="text/css">
    <link href='https://fonts.googleapis.com/css?family=Roboto:400,300,300italic,500,700,900' rel='stylesheet' type='text/css'>


  <body class="theme-style-1">
    <div id="wrapper">
      <!--HEADER START-->
      <?php include('includes/header.php'); ?>
      <!--HEADER END-->


      <!--INNER BANNER START-->
      <section id="inner-banner" style="background:#e0e0e0; color: black" ;" class="welcome-banner">

        <div class="container">

          <h1 style="color: black;">Recruteurs | Publier un emploi</h1>

        </div>

      </section>

      <!--INNER BANNER END-->


      <style>
        body {
          background: #f8f9fa;
          /* padding: 40px 0; */
        }

        .form-container {
          background: #fff;
          border-radius: 8px;
          padding: 30px;
          box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
      </style>
      <!--MAIN START-->

      <div id="main">
        <!--Signup FORM START-->
        <form name="empsignup" enctype="multipart/form-data" method="post">
          <input type="hidden" name="csrftoken" value="<?php echo htmlentities($_SESSION['token']); ?>" />


          <section class="resum-form padd-tb">

            <div class="container">
              <?php if (@$error) { ?>
                <div class="alert alert-danger"><strong>Erreur :</strong> <?php echo htmlentities($error); ?></div>
              <?php } ?>
              <?php if (@$msg) { ?>
                <div class="alert alert-success"><strong>Succès :</strong> <?php echo htmlentities($msg); ?></div>
              <?php } ?>

              <div class="form-container">
                <h4 class="mb-4 text-center">Publier une offre</h4>
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label>Catégorie*</label>
                    <select name="category" class="form-control" required>
                      <option value="">Sélectionner</option>
                      <?php
                      $sqlt = "SELECT CategoryName FROM tblcategory ORDER BY CategoryName ASC";
                      $queryt = $dbh->prepare($sqlt);
                      $queryt->execute();
                      $results = $queryt->fetchAll(PDO::FETCH_OBJ);
                      foreach ($results as $result) {
                        echo '<option value="' . htmlentities($result->CategoryName) . '">' . htmlentities($result->CategoryName) . '</option>';
                      }
                      ?>
                    </select>
                  </div>
                  <div class="form-group col-md-6">
                    <label>Titre du poste*</label>
                    <input type="text" name="jobtitle" class="form-control" required placeholder="Ex: Développeur Web">
                  </div>
                </div>







                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label>Type d'emploi*</label>
                    <select name="jobtype" class="form-control" required>
                      <option value="Full Time">Temps plein</option>
                      <option value="Part Time">Temps partiel</option>
                      <option value="Freelance">Freelance</option>
                      <option value="Internship">Stage</option>
                    </select>
                  </div>
                  <div class="form-group col-md-6">
                    <label>Salaire*</label>
                    <input type="text" name="salarypackage" class="form-control" placeholder="Ex: 250.000AR- 300.000AR" required>
                  </div>
                </div>



                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label>Compétences*</label>
                    <input type="text" name="skills" class="form-control" placeholder="HTML, CSS, JS" required>
                  </div>
                  <div class="form-group col-md-6">
                    <label>Expérience*</label>
                    <input type="text" name="experience" class="form-control" placeholder="0-5 ans" required>
                  </div>
                </div>

                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label>Localisation*</label>
                    <input type="text" name="joblocation" class="form-control" placeholder="Paris, Lyon..." required>
                  </div>
                  <div class="form-group col-md-6">
                    <label>Date limite*</label>
                    <input type="date" name="jed" class="form-control" required>
                  </div>
                </div>

                <div class="form-group">
                  <label>Description du poste*</label>
                  <textarea name="description" class="form-control" rows="5" required></textarea>
                </div>

                <div class="text-center">
                  <button type="submit" name="submit" class="btn btn-primary px-4" style="margin-bottom: 2rem; background-color: green; padding: 1.5rem; font-size: 1.6rem;">Publier l'offre</button>
                </div>
              </div>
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
<?php } ?>