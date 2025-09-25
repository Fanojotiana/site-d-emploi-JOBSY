<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['jpaid'] == 0)) {
  header('location:logout.php');
} else {


?>
  <!DOCTYPE html>
  <html lang="en" class="no-focus"> <!--<![endif]-->

  <head>
    <title>JobSy - Candidat</title>
    <link rel="stylesheet" id="css-main" href="assets/css/codebase.min.css">

  </head>

  <body>
    <div id="page-container" class="sidebar-o sidebar-inverse side-scroll page-header-fixed main-content-narrow">


      <?php include_once('includes/sidebar.php'); ?>

      <?php include_once('includes/header.php'); ?>

      <!-- Main Container -->
      <main id="main-container">
        <!-- Page Content -->
        <div class="content">

          <!-- Register Forms -->
          <h2 class="content-heading">Voir les détails du candidat </h2>
          <div class="row">
            <div class="col-md-12">
              <!-- Bootstrap Register -->
              <div class="block block-themed">
                <div class="block-header bg-gd-emerald">
                  <h3 class="block-title">Voir les détails du candidat </h3>

                </div>
                <div class="block-content">

                  <?php
                  $vid = $_GET['viewid'];
                  $sql = "SELECT * FROM tbljobseekers WHERE id = :vid";
                  $query = $dbh->prepare($sql);
                  $query->execute([
                    ':vid' => $vid
                  ]);

                  $results = $query->fetchAll(PDO::FETCH_OBJ);

                  $cnt = 1;
                  if ($query->rowCount() > 0) {
                    foreach ($results as $row) {               ?>
                      <table border="1" class="table table-bordered table-striped table-vcenter js-dataTable-full-pagination">
                        <tr>
                          <th>Nom complet</th>
                          <td><?php echo $row->FullName; ?></td>
                          <th>Adresse email</th>
                          <td><?php echo $row->EmailId; ?></td>

                        </tr>


                        <tr>
                          <th>Telephone</th>
                          <td><?php echo $row->ContactNumber; ?></td>
                          <th>CV </th>
                          <td><a href="../CV_candidat/<?php echo htmlentities($row->Resume); ?>" width="100" height="100" target="_blank"><strong>CV</strong></a></td>

                        </tr>
                        <tr>
                          <th colspan="6" style="text-align: center;color: black; font-size: 1.3rem;"><strong>À propos du candidat</strong></th>
                        </tr>
                        <tr>
                          <td colspan="6"><?php echo $row->AboutMe; ?></td>
                        </tr>
                        <tr>
                          <th> Photo de profil </th>
                          <td><img src="../images/<?php echo $row->ProfilePic; ?>" width="100" height="100"></td>
                          <th>Compétences </th>
                          <td><?php echo $row->Skills; ?></td>

                        </tr>

                    <?php $cnt = $cnt + 1;
                    }
                  } ?>

                      </table>


                </div>
              </div>
              <!-- END Bootstrap Register -->
            </div>

          </div>
        </div>
        <!-- END Page Content -->
      </main>
      <!-- END Main Container -->

      <?php include_once('includes/footer.php'); ?>
    </div>
    <!-- END Page Container -->

    <!-- Codebase Core JS -->
    <script src="assets/js/core/jquery.min.js"></script>
    <script src="assets/js/core/popper.min.js"></script>
    <script src="assets/js/core/bootstrap.min.js"></script>
    <script src="assets/js/core/jquery.slimscroll.min.js"></script>
    <script src="assets/js/core/jquery.scrollLock.min.js"></script>
    <script src="assets/js/core/jquery.appear.min.js"></script>
    <script src="assets/js/core/jquery.countTo.min.js"></script>
    <script src="assets/js/core/js.cookie.min.js"></script>
    <script src="assets/js/codebase.js"></script>
  </body>

  </html>
<?php }  ?>