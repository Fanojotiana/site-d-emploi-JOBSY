<?php
session_start();
//Database 
include('includes/config.php');
error_reporting(0);
//verife Session
if (strlen($_SESSION['emplogin']) == 0) {
  header('location:logout.php');
} else {
  if (isset($_POST['submit'])) {


    $jobid = $_GET['jobid'];
    $jsid = $_GET['jsid'];
    $status = $_POST['status'];
    $msg = $_POST['message'];


    $sql = "INSERT INTO tblmessage (JobID, UserID, Message, Status) VALUES (:jobid, :jsid, :msg, :status)";
    $query = $dbh->prepare($sql);
    $query->execute([
      ':jobid' => $jobid,
      ':jsid' => $jsid,
      ':msg' => $msg,
      ':status' => $status
    ]);

    $sql1 = "UPDATE tblapplyjob SET Status = :status WHERE JobId = :jobid AND UserId = :jsid";

    $query1 = $dbh->prepare($sql1);
    $query1->execute([
      ':jobid' => $jobid,
      ':jsid' => $jsid,
      ':status' => $status
    ]);

    echo '<script>alert("Statut à jour avec succès")</script>';
    echo "<script>window.location.href ='candidates-listings.php'</script>";
  }

?>

  <!DOCTYPE html>

  <html>

  <head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Candidat | Profil </title>

    <!--CUSTOM CSS-->

    <link href="../css/custom.css" rel="stylesheet" type="text/css">

    <!--BOOTSTRAP CSS-->

    <link href="../css/bootstrap.css" rel="stylesheet" type="text/css">
    <!-- <link href="../css/bootstrap4.css" rel="stylesheet" type="text/css"> -->

    <!--COLOR CSS-->

    <link href="../css/color.css" rel="stylesheet" type="text/css">

    <!--RESPONSIVE CSS-->

    <link href="../css/responsive.css" rel="stylesheet" type="text/css">

    <!--OWL CAROUSEL CSS-->

    <link href="../css/owl.carousel.css" rel="stylesheet" type="text/css">

    <!--FONTAWESOME CSS-->

    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <!--SCROLL FOR SIDEBAR NAVIGATION-->

    <link href="../css/jquery.mCustomScrollbar.css" rel="stylesheet" type="text/css">

    <!--FAVICON ICON-->

    <link rel="icon" href="images/favicon.ico" type="image/x-icon">

    <!--GOOGLE FONTS-->

    <link href='https://fonts.googleapis.com/css?family=Roboto:400,300,300italic,500,700,900' rel='stylesheet' type='text/css'>

    <!--[if lt IE 9]>

      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>

      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>

    <![endif]-->
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css"> -->


  </head>



  <body class="theme-style-1">

    <!--WRAPPER START-->

    <div id="wrapper">

      <!--HEADER START-->

      <?php include('includes/header.php'); ?>

      <!--HEADER END-->



      <!--INNER BANNER START-->

      <section id="inner-banner" style="background:#e0e0e0; color: black" ;" class="welcome-banner">

        <div class="container">

          <h1 style="color: black;">A propos de: <?php echo htmlentities($_GET['name']); ?></h1>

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
                    <?php
                    //Getting User Id
                    $jobid = $_GET['jobid'];
                    $name = $_GET['name'];
                    $jsid = $_GET['jsid'];
                    // Fetching User Details
                    $sql = "SELECT tbljobs.*, tblapplyjob.*  
        FROM tblapplyjob 
        JOIN tbljobs ON tblapplyjob.JobId = tbljobs.jobId  
        WHERE tbljobs.jobId = :jobid AND tblapplyjob.UserId = :jsid";

                    $query = $dbh->prepare($sql);
                    $query->execute([
                      ':jobid' => $jobid,
                      ':jsid' => $jsid
                    ]);


                    $results = $query->fetchAll(PDO::FETCH_OBJ);
                    foreach ($results as $result) {
                    ?>





                      <div class="text-box">

                        <h2 style="color: blue">Détail de l'emploi</h2>


                        <table class="table table-bordered table-hover data-tables">
                          <tr>
                            <th>Nom de l'emploi</th>
                            <td><?php echo $result->jobTitle; ?></td>
                            <th>Salaire </th>
                            <td>$<?php echo $result->salaryPackage; ?></td>
                          </tr>
                          <tr>
                            <th>Déscription de l'emploi</th>
                            <td colspan="3"><?php echo $result->jobDescription; ?></td>
                          </tr>
                          <tr>
                            <th>Lieu</th>
                            <td><?php echo $result->jobLocation; ?></td>
                            <th>Compétences requises</th>
                            <td><?php echo $result->skillsRequired; ?></td>
                          </tr>
                          <tr>
                            <th>Date de postulation</th>
                            <td><?php echo $result->Applydate; ?></td>
                            <th>Deadline</th>
                            <td><?php echo $result->JobExpdate; ?></td>
                          </tr>


                          <th>Statut</th>
                          <td colspan="3"> <?php
                                            if ($result->Status == "") {
                                              echo "Pas encore de réponse";
                                            } else {
                                              echo $pstatus = $result->Status;
                                            }; ?></td>
                          </tr>
                        </table>
                      </div>


                  </div>
                  <?php if ($result->Status != '') {
                        $ret = "SELECT tblmessage.* FROM tblmessage WHERE tblmessage.JobID = :jobid ORDER BY tblmessage.ID DESC";
                        $query1 = $dbh->prepare($ret);
                        $query1->execute([
                          ':jobid' => $jobid
                        ]);

                        $cnt = 1;
                        $results = $query1->fetchAll(PDO::FETCH_OBJ);

                  ?>
                    <div class="summary-box">

                      <h4 style="color: blue">Historique de Message</h4>

                      <table id="datatable" class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">

                        <tr>
                          <th>#</th>
                          <th>Message</th>
                          <th>Status</th>
                          <th>Time</th>
                        </tr>
                        <?php
                        foreach ($results as $row1) {
                        ?>
                          <tr>
                            <td><?php echo $cnt; ?></td>
                            <td><?php echo $row1->Message; ?></td>
                            <td><?php echo $row1->Status; ?></td>
                            <td><?php echo $row1->ResponseDate; ?></td>
                          </tr>
                        <?php $cnt = $cnt + 1;
                        } ?>

                      </table>
                    <?php  }
                      if ($result->Status == "" || $result->Status == "Sort Listed") {
                    ?>


                    </div>

                    <div class="summary-box">



                      <p align="center">
                        <button id="takeActionBtn" type="button" class="btn btn-success" style="color: black; font-size: 1.5rem;">
                          Intervenir
                        </button>
                      </p>
                      <script>
                        document.getElementById('takeActionBtn').addEventListener('click', () => {
                          /* ouvre une nouvelle fenêtre de 600 x 600 */
                          window.open(
                            'take_action.php?jobid=<?php echo $jobid; ?>&jsid=<?php echo $jsid; ?>', // passe les paramètres si besoin
                            'takeAction',
                            'width=600,height=600,left=100,top=100'
                          );
                        });

                        /* si vous voulez réagir au message de la popup qui se ferme : */
                        window.addEventListener('message', (e) => {
                          if (e.data === 'action-done') {
                            // par ex. recharger la table des messages
                            location.reload();
                          }
                        });
                      </script>

                  <?php }
                    } ?>
                  <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="exampleModalLabel">Intervenir</h5>
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                          </button>
                        </div>
                        <div class="modal-body">
                          <table class="table table-bordered table-hover data-tables">

                            <form method="post" name="submit">

                              <tr>
                                <th>Message :</th>
                                <td>
                                  <textarea name="message" placeholder="Message" rows="12" cols="14" class="form-control wd-450" required="true"></textarea>
                                </td>
                              </tr>

                              <tr>
                                <th>Status :</th>
                                <td>

                                  <select name="status" class="form-control wd-450" required="true">
                                    <option value="">Select Option</option>
                                    <?php if ($result->Status == ""): ?>
                                      <option value="Sort Listed">Préselectionné</option>
                                      <option value="">Embauché</option>
                                      <option value="Rejected">Rejeté</option>
                                    <?php elseif ($result->Status == "Sort Listed"): ?>
                                      <option value="">Embauché</option>
                                      <option value="Rejected">Rejeté</option>
                                    <?php endif; ?>
                                  </select>
                                </td>
                              </tr>
                          </table>
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                          <button type="submit" name="submit" class="btn btn-primary">Modifier</button>

                          </form>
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
      <?php include('includes/footer.php'); ?>

      <!--FOOTER END-->

    </div>

    <!--WRAPPER END-->




    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- <script src="../js/bootstrap4.min.js"></script> -->
    <script src="../js/owl.carousel.min.js"></script>
    <script src="../js/jquery.velocity.min.js"></script>
    <script src="../js/jquery.kenburnsy.js"></script>
    <!-- <script src="../js/jquery.mCustomScrollbar.concat.min.js"></script> -->
    <script src="../js/form.js"></script>
    <script src="../js/custom.js"></script>
  </body>

  </html>
<?php } ?>