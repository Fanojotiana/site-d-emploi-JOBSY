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
  if (empty($_SESSION['token2'])) {
    $_SESSION['token2'] = bin2hex(random_bytes(32));
  }

  if (isset($_POST['update'])) {

    //Verifying CSRF Token
    if (!empty($_POST['csrftoken2'])) {
      if (hash_equals($_SESSION['token2'], $_POST['csrftoken2'])) {

        //Getting Jobid
        $jid = intval($_GET['jobid']);
        //Geeting Employer Id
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
        $isactive = $_POST['status'];



        $sql = "UPDATE tbljobs SET 
    jobCategory = :category,
    jobTitle = :jontitle,
    jobType = :jobtype,
    salaryPackage = :salpackg,
    skillsRequired = :skills,
    experience = :exprnce,
    jobLocation = :joblocation,
    jobDescription = :jobdesc,
    JobExpdate = :jed,
    isActive = :isactive 
WHERE employerId = :eid AND jobId = :jid";

        $query = $dbh->prepare($sql);
        $query->execute([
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
          ':jid' => $jid,
          ':eid' => $empid
        ]);


        $msg = " Emploi mis à jour avec succès";
        unset($_SESSION['token2']);
      }
    }
  }

?>

  <!DOCTYPE html>
  <html>

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Recruteurs | Emploi</title>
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


      <?php
      //Getting Jobid
      $jid = intval($_GET['jobid']);
      //Geeting Employer Id
      $empid = $_SESSION['emplogin'];
      // Fetching jobs
      $sql = "SELECT tbljobs.*, tblemployers.CompnayLogo 
        FROM tbljobs 
        JOIN tblemployers ON tblemployers.id = tbljobs.employerId  
        WHERE tbljobs.employerId = :eid AND tbljobs.jobId = :jid";

      $query = $dbh->prepare($sql);
      $query->execute([
        ':eid' => $empid,
        ':jid' => $jid
      ]);

      $results = $query->fetchAll(PDO::FETCH_OBJ);
      if ($query->rowCount() > 0) {
        foreach ($results as $result) {
      ?>

          <section id="inner-banner" style="background:#e0e0e0; color: black" ;" class="welcome-banner">

            <div class="container">

              <h1 style="color: black;"> Modification: <?php echo htmlentities($result->jobTitle); ?></h1>

            </div>

          </section>



          <div id="main">
            <form name="empsignup" enctype="multipart/form-data" method="post">
              <input type="hidden" name="csrftoken2" value="<?php echo htmlentities($_SESSION['token2']); ?>" />


              <section class="resum-form padd-tb">

                <div class="container" style=" background: #fff; border-radius: 8px; padding: 30px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
                  <!--Success and error message -->
                  <?php if (@$error) { ?><div class="errorWrap">
                      <strong>ERREUR</strong> : <?php echo htmlentities($error); ?>
                    </div><?php } ?>

                  <?php if (@$msg) { ?><div class="succMsg">
                      <strong>Succès</strong> : <?php echo htmlentities($msg); ?>
                    </div><?php } ?>

                  <class="form-container">
                    <h4 class="mb-4 text-center"></h4>
                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label>Categorie</label>
                        <select name='category' class="form-control" required>
                          <option value="<?php echo htmlentities($result->jobCategory); ?>"><?php echo htmlentities($result->jobCategory); ?></option>
                          <?php
                          $sqlt = "SELECT CategoryName FROM tblcategory order by CategoryName asc";
                          $queryt = $dbh->prepare($sqlt);
                          $queryt->execute();
                          $results = $queryt->fetchAll(PDO::FETCH_OBJ);
                          $cnt = 1;
                          if ($queryt->rowCount() > 0) {
                            foreach ($results as $row) { ?>
                              <option value="<?php echo htmlentities($row->CategoryName); ?>"><?php echo htmlentities($row->CategoryName); ?></option>
                          <?php  }
                          } ?>

                        </select>
                      </div>
                      <div class="form-group col-md-6">
                        <label>Titre du poste</label>
                        <input type="text" name="jobtitle" class="form-control" required placeholder="Ex: Développeur Web">
                      </div>
                    </div>




                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label>Nom de l'emploi</label>
                        <input type="text" name="jobtitle" required value="<?php echo htmlentities($result->jobTitle); ?>" autocomplete="off">
                      </div>



                      <div class="form-group col-md-6">
                        <label>Type d'emploi</label>



                        <select class="form-control" name="jobtype">
                          <option value="<?php echo htmlentities($result->jobType); ?>"><?php echo htmlentities($result->jobType); ?></option>
                          <option value="Full Time">Plein temps</option>
                          <option value="Part Time">A temps partiel</option>
                          <option value="Half Time">Mi-tepms</option>
                          <option value="Freelance">Freelance</option>
                          <option value="Contract">Contrat</option>
                          <option value="Internship">Stage</option>
                          <option value="Temporary">Temporaire</option>
                        </select>



                      </div>
                    </div>



                    <div class="form-row">
                      <div class="form-group col-md-6">

                        <label>Salaire / mois</label>
                        <input type="text" value="<?php echo htmlentities($result->salaryPackage);   ?>" name="salarypackage" required>

                      </div>


                      <div class="form-group col-md-6">
                        <label>Compétences requises</label>
                        <input type="text" value="<?php echo htmlentities($result->skillsRequired); ?>" name="skills" required>
                      </div>


                    </div>


                    <div class="form-group col-md-6">
                      <label>Experience</label>
                      <input type="text" value="<?php echo htmlentities($result->experience); ?>" name="experience" required>
                    </div>





                    <div class="form-row">

                      <div class="form-group col-md-6">
                        <label>Lieu</label>
                        <input type="text" value="<?php echo htmlentities($result->jobLocation); ?>" name="joblocation" required>
                      </div>
                      <div class="form-group col-md-6">
                        <label>Date du poste</label>
                        <input type="date" placeholder="e.g. 0-5" name="jed" value="<?php echo htmlentities($result->JobExpdate); ?>" required class="form-control">
                      </div>
                    </div>


                    <div class="form-row">
                      <div class="form-group col-md-12">
                        <h4>Description de l'emploi</h4>
                        <div class="text-editor-box">
                          <textarea name="description" required autocomplete="off"><?php echo htmlentities($result->jobDescription); ?></textarea>
                        </div>

                      </div>
                    </div>

                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label>Statut de l'emploi</label>



                        <select class="form-control" name="status">

                          <!-- if job is active -->
                          <?php if ($result->isActive == 1): ?>
                            <option value="<?php echo htmlentities($result->isActive); ?>">Active</option>
                            <option value="0">In Active</option>
                            <option value="2">Job Filled</option>
                          <?php endif; ?>

                          <!-- if job is Inactive -->
                          <?php if ($result->isActive == 0): ?>
                            <option value="<?php echo htmlentities($result->isActive); ?>">Active</option>
                            <option value="1"> Active</option>
                            <option value="2">Job Filled</option>
                          <?php endif; ?>

                          <!-- if job is Filled -->
                          <?php if ($result->isActive == 2): ?>
                            <option value="<?php echo htmlentities($result->isActive); ?>">Job Filled</option>
                            <option value="1"> Active</option>
                          <?php endif; ?>
                        </select>



                      </div>
                    </div>

                <?php }
            } ?>

                <div class="form-group col-md-12" ">

                  <div class=" btn-col">

                  <input type="submit" name="update" value="Modifier">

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
<?php } ?>