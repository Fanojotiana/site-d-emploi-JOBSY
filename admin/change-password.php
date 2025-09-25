<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
error_reporting(0);
if (strlen($_SESSION['jpaid'] == 0)) {
    header('location:logout.php');
} else {
    if (isset($_POST['submit'])) {
        $adminid = $_SESSION['jpaid'];
        $cpassword = md5($_POST['currentpassword']);
        $newpassword = md5($_POST['newpassword']);
        $sql = "SELECT ID FROM tbladmin WHERE ID = :adminid AND Password = :cpassword";
        $query = $dbh->prepare($sql);
        $query->execute([
            ':adminid' => $adminid,
            ':cpassword' => $cpassword
        ]);
        $results = $query->fetchAll(PDO::FETCH_OBJ);


        if ($query->rowCount() > 0) {
            $con = "UPDATE tbladmin SET Password = :newpassword WHERE ID = :adminid";
            $chngpwd1 = $dbh->prepare($con);
            $chngpwd1->execute([
                ':adminid' => $adminid,
                ':newpassword' => $newpassword
            ]);


            echo '<script>alert("Succès")</script>';
        } else {
            echo '<script>alert("Erreur")</script>';
        }
    }
?>
    <!doctype html>
    <html lang="en" class="no-focus"> <!--<![endif]-->

    <head>
        <title>Job SY | Modification mot de passe</title>
        <link rel="stylesheet" id="css-main" href="assets/css/codebase.min.css">
        <script type="text/javascript">
            function checkpass() {
                if (document.changepassword.newpassword.value != document.changepassword.confirmpassword.value) {
                    alert('New Password and Confirm Password field does not match');
                    document.changepassword.confirmpassword.focus();
                    return false;
                }
                return true;
            }
        </script>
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
                    <h2 class="content-heading">Modification mot de passe</h2>
                    <div class="row">
                        <div class="col-md-12">
                            <!-- Bootstrap Register -->
                            <div class="block block-themed">
                                <div class="block-header bg-gd-emerald">
                                    <h3 class="block-title">Complétez les cases</h3>

                                </div>
                                <div class="block-content">
                                    <form method="post" onsubmit="return checkpass();" name="changepassword">
                                        <div class="form-group row">
                                            <label class="col-12" for="register1-username">Ancien mot de passe:</label>
                                            <div class="col-12">
                                                <input type="password" class="form-control" name="currentpassword" id="currentpassword" required='true'>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-12" for="register1-email">Nouveau mot de passe:</label>
                                            <div class="col-12">
                                                <input type="password" class="form-control" name="newpassword" class="form-control" required="true">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-12" for="register1-password">Confirmation du mot de passe:</label>
                                            <div class="col-12">
                                                <input type="password" class="form-control" name="confirmpassword" id="confirmpassword" required='true'>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-12">
                                                <button type="submit" class="btn btn-alt-success" name="submit">
                                                    <i class="fa fa-plus mr-5"></i> Valider
                                                </button>
                                            </div>
                                        </div>
                                    </form>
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