<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: text/html; charset=utf-8');
include('includes/dbconnection.php');
$dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (!isset($_SESSION['jpaid']) || strlen($_SESSION['jpaid'] == 0)) {
    header('location:logout.php');
} else {
    if (isset($_POST['submit'])) {


        $category = $_POST['category'];
        $description = $_POST['description'];
        $isactive = $_POST['isactive'];


        $sql = "INSERT INTO tblcategory (CategoryName, Description, Is_Active) VALUES (:category, :description, :isactive)";
        $query = $dbh->prepare($sql);
        $query->execute([
            ':category' => $category,
            ':description' => $description,
            ':isactive' => $isactive
        ]);


        $query->execute();

        $LastInsertId = $dbh->lastInsertId();
        if ($LastInsertId > 0) {
            echo '<script>alert("Categorie créée avec succès.")</script>';
            echo "<script>window.location.href ='manage-category.php'</script>";
        } else {
            echo '<script>alert("Erreur")</script>';
        }
    }

?>
    <!doctype html>
    <html lang="en" class="no-focus"> <!--<![endif]-->

    <head>
        <title>JobSy - Ajout de Categorie</title>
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
                    <h2 class="content-heading">Ajout de catégorie</h2>
                    <div class="row">
                        <div class="col-md-12">
                            <!-- Bootstrap Register -->
                            <div class="block block-themed">
                                <div class="block-header bg-gd-emerald">
                                    <h3 class="block-title">Ajout de catégorie</h3>

                                </div>
                                <div class="block-content">

                                    <form method="post">

                                        <div class="form-group row">
                                            <label class="col-12" for="register1-email">Categorie: </label>
                                            <div class="col-12">
                                                <input type="text" class="form-control" value="" name="category" required="true">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-12" for="register1-email">Description du catégorie:</label>
                                            <div class="col-12">
                                                <textarea class="form-control" rows="5" name="description" required="true"></textarea>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-12" for="register1-email">Statut (actif):</label>
                                            <div class="col-12">
                                                <select name="isactive" class="form-control" id="" required>
                                                    <option value="1">Actif</option>
                                                    <option value="0">Inactif</option>
                                                </select>


                                            </div>
                                        </div>


                                        <div class="form-group row">
                                            <div class="col-12">
                                                <button type="submit" class="btn btn-alt-success" name="submit">
                                                    <i class="fa fa-plus mr-5"></i> Ajouter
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