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
    <title>JobSy - Recruteur Detail</title>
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
          <h2 class="content-heading">Voir les détails du recruteur </h2>
          <div class="row">
            <div class="col-md-12">
              <!-- Bootstrap Register -->
              <div class="block block-themed">
                <div class="block-header bg-gd-emerald">
                  <h3 class="block-title">Voir les détails du recruteur</h3>

                </div>
                <div class="block-content">

                  <?php
                  $vid = $_GET['viewid'];

                  $sql = "SELECT * FROM tblemployers WHERE id = :vid";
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
                          <th>Nom de l'entreprise</th>
                          <td><?php echo $row->CompnayName; ?></td>
                          <th>Logo de l'entreprise</th>
                          <td><img src="../employers/employerslogo/<?php echo $row->CompnayLogo; ?>" width="100" height="100"></td>
                          <th>Company Tag Line</th>
                          <td><?php echo $row->CompanyTagline; ?></td>
                        </tr>


                        <tr>
                          <th>Personne concernée</th>
                          <td><?php echo $row->ConcernPerson; ?></td>
                          <th>Email</th>
                          <td><?php echo $row->EmpEmail; ?></td>
                          <th>Slogan de l’entreprise</th>
                          <td><?php echo $row->CompanyTagline; ?></td>
                        </tr>
                        <tr>
                          <th colspan="6" style="text-align: center;color: black; text-transform: uppercase;">Description de l'entreprise</th>
                        </tr>
                        <tr>
                          <td colspan="6"><?php echo $row->CompnayDescription; ?></td>
                        </tr>
                        <tr>
                          <th>Industrie</th>
                          <td><?php echo $row->industry; ?></td>
                          <th>Entité commerciale</th>
                          <td><?php echo $row->typeBusinessEntity; ?></td>
                          <th>Lieu</th>
                          <td><?php echo $row->lcation; ?></td>
                        </tr>
                        <tr>
                          <th>Site web de l'entreprise</th>
                          <td><?php echo $row->CompanyUrl; ?></td>
                          <th>Nombre d'employers</th>
                          <td><?php echo $row->noOfEmployee; ?></td>
                          <th>Etablie en</th>
                          <td><?php echo $row->establishedIn; ?></td>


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