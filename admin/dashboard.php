<?php
// var_dump($totemp);
session_start();
// var_dump($_SESSION);
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['jpaid'] == 0)) {
    header('location:logout.php');
} else {
?>

    <!Doctype html>
    <html lang="en" class="no-focus"> <!--<![endif]-->

    <head>
        <title>JobSy - Admin Dashboard</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <link rel="stylesheet" id="css-main" href="assets/css/codebase.min.css">
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    </head>

    <body>
        <div id="page-container" class="sidebar-o sidebar-inverse side-scroll page-header-fixed main-content-narrow">

            <?php include_once('includes/sidebar.php'); ?>

            <?php include_once('includes/header.php'); ?>


            <!-- Main Container -->
            <main id="main-container">
                <!-- Page Content -->
                <div class="content">
                    <div class="block-header bg-gd-emerald">
                        <h3 class="block-title">Tableau de bord</h3>

                    </div>
                    <hr />
                    <div class="row gutters-tiny invisible" data-toggle="appear">
                        <!-- Row #1 -->
                        <div class="col-6 col-md-4 col-xl-6">
                            <?php
                            $sql1 = "SELECT id from tblcategory";
                            $query1 = $dbh->prepare($sql1);
                            $query1->execute();
                            $results = $query1->fetchAll(PDO::FETCH_OBJ);
                            $totcat = $query1->rowCount(); ?>
                            <a class="block text-center" href="manage-category.php">
                                <div class="block-content ribbon ribbon-bookmark ribbon-crystal ribbon-left bg-gd-dusk">


                                    <div class="ribbon-box"><?php echo htmlentities($totcat); ?></div>
                                    <p class="mt-5">
                                        <i class="si si-book-open fa-3x text-white-op"></i>
                                    </p>
                                    <p class="font-w600 text-white">Total catégorie d'emplois</p>
                                </div>
                            </a>
                        </div>
                        <div class="col-6 col-md-4 col-xl-6">
                            <?php
                            $sql2 = "SELECT id from tblemployers";
                            $query2 = $dbh->prepare($sql2);
                            $query2->execute();
                            $results = $query2->fetchAll(PDO::FETCH_OBJ);
                            $totemp = $query2->rowCount();
                            ?>
                            <a class="block text-center" href="employer-list.php">
                                <div class="block-content ribbon ribbon-bookmark ribbon-crystal ribbon-left bg-gd-dusk">

                                    <div class="ribbon-box"><?php echo htmlentities($totemp); ?></div>
                                    <p class="mt-5">
                                        <i class="fa fa-building fa-3x text-white-op"></i>
                                    </p>
                                    <p class="font-w600 text-white">Total de recruteurs enregistrés</p>
                                </div>
                            </a>
                        </div>
                        <div class="col-6 col-md-4 col-xl-6">
                            <?php
                            $sql3 = "SELECT id from tbljobseekers";
                            $query3 = $dbh->prepare($sql3);
                            $query3->execute();
                            $results = $query3->fetchAll(PDO::FETCH_OBJ);
                            $totcan = $query3->rowCount();
                            ?>
                            <a class="block text-center" href="reg-jobseekers.php">
                                <div class="block-content ribbon ribbon-bookmark ribbon-crystal ribbon-left bg-gd-sea">

                                    <div class="ribbon-box"><?php echo htmlentities($totcan); ?></div>
                                    <p class="mt-5">
                                        <i class="fa fa-users fa-3x text-white-op"></i>
                                    </p>
                                    <p class="font-w600 text-white">Total de candidats enregistrés</p>
                                </div>
                            </a>
                        </div>
                        <div class="col-6 col-md-4 col-xl-6">
                            <?php
                            $sql4 = "SELECT jobId from tbljobs";
                            $query4 = $dbh->prepare($sql4);
                            $query4->execute();
                            $results = $query4->fetchAll(PDO::FETCH_OBJ);
                            $totaljobs = $query4->rowCount();
                            ?>
                            <a class="block text-center" href="all-listed-jobs.php">
                                <div class="block-content ribbon ribbon-bookmark ribbon-crystal ribbon-left bg-gd-sea">

                                    <div class="ribbon-box"><?php echo htmlentities($totaljobs); ?></div>
                                    <p class="mt-5">
                                        <i class="fa fa-tasks fa-3x text-white-op"></i>
                                    </p>
                                    <p class="font-w600 text-white">Total d'emplois</p>
                                </div>
                            </a>
                        </div>

                        <!-- END Row #1 -->
                    </div>

                    <canvas id="myChart" width="400" height="200"></canvas>


                    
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

        <!-- Page JS Plugins -->
        <script src="assets/js/plugins/chartjs/Chart.bundle.min.js"></script>

        <!-- Page JS Code -->
        <script src="assets/js/pages/be_pages_dashboard.js"></script>
       <!-- Graphique intégré dans une carte Bootstrap stylée -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Graphique des statistiques</h6>
    </div>
    <div class="card-body">
        <canvas id="myChart" width="100%" height="40"></canvas>
    </div>
</div>

<?php
$totalCategories = intval($totcat);
$totalEmployers = intval($totemp);
$totalCandidates = intval($totcan);
$totalJobs = intval($totaljobs);
?>

<script>
    const ctx = document.getElementById('myChart').getContext('2d');

    const myChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Catégories', 'Recruteurs', 'Candidats', 'Emplois'],
            datasets: [{
                label: 'Statistiques',
                data: [
                    <?= $totalCategories ?>,
                    <?= $totalEmployers ?>,
                    <?= $totalCandidates ?>,
                    <?= $totalJobs ?>
                ],
                backgroundColor: [
                    '#4e73df',
                    '#1cc88a',
                    '#36b9cc',
                    '#f6c23e'
                ],
                borderColor: [
                    '#2e59d9',
                    '#17a673',
                    '#2c9faf',
                    '#dda20a'
                ],
                borderWidth: 1,
                borderRadius: 8,
                barThickness: 40
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    labels: {
                        color: '#333',
                        font: {
                            size: 14,
                            family: "'Segoe UI', sans-serif",
                            weight: 'bold'
                        }
                    }
                },
                tooltip: {
                    backgroundColor: '#fff',
                    titleColor: '#000',
                    bodyColor: '#000',
                    borderColor: '#ccc',
                    borderWidth: 1
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        color: '#333',
                        font: {
                            size: 12,
                            family: "'Segoe UI', sans-serif"
                        }
                    },
                    grid: {
                        color: '#eee'
                    }
                },
                x: {
                    ticks: {
                        color: '#333',
                        font: {
                            size: 12,
                            family: "'Segoe UI', sans-serif"
                        }
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>




    </body>

    </html>
<?php }  ?>