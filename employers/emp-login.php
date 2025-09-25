<?php
ob_start(); // tout en haut

session_start();
include('includes/config.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_POST['signin'])) {
    $uname = $_POST['email'];
    $password = $_POST['password'];
    //   echo password_hash("admin123", PASSWORD_DEFAULT);


    // 1. Vérifier si c'est un admin
    $sql_admin = "SELECT ID, Email, Password FROM tbladmin WHERE Email = :email";
    $query_admin = $dbh->prepare($sql_admin);
    $query_admin->execute([
        ':email' => $uname
    ]);

    $admin_result = $query_admin->fetch(PDO::FETCH_OBJ);
    //   var_dump($admin_result);
    //   if ($admin_result) {
    //     echo "Mot de passe dans la base : " . $admin_result->Password . "<br>";
    //     echo "Mot de passe entré : " . $password . "<br>";
    //   }


    // Désactive le cache dans le navigateur
    // header("Cache-Control: no-cache, no-store, must-revalidate");
    // header("Pragma: no-cache");
    // header("Expires: 0");



    if ($query_admin->rowCount() > 0 && $admin_result) {
        if (password_verify($password, $admin_result->Password)) {
            $_SESSION['jpaid'] = $admin_result->ID;

            if (!empty($_POST["remember"])) {
                setcookie("user_login", $_POST["email"], time() + (10 * 365 * 24 * 60 * 60));
                setcookie("userpassword", $_POST["password"], time() + (10 * 365 * 24 * 60 * 60));
            } else {
                setcookie("user_login", "");
                setcookie("userpassword", "");
            }

            $_SESSION['signin'] = $_POST['email'];
            echo "<script type='text/javascript'> document.location ='../admin/dashboard.php'; </script>";
            exit();
        } else {
            echo "<script>alert('Mot de passe incorrect (admin)');</script>";
            exit();
        }
    }


    // 2. Sinon, vérifier si c’est un recruteur
    $sql = "SELECT id, ConcernPerson, EmpEmail, EmpPassword FROM tblemployers WHERE EmpEmail = :usname";
    $query = $dbh->prepare($sql);
    $query->execute([
        ':usname' => $uname
    ]);

    $results = $query->fetchAll(PDO::FETCH_OBJ);

    if ($query->rowCount() > 0) {
        foreach ($results as $row) {
            $hashpass = $row->EmpPassword;
            $_SESSION['emplogin'] = $row->id;
        }

        if (password_verify($password, $hashpass)) {
            header('Location: job-listing.php');
            exit();
        } else {
            echo "<script>alert('Mot de passe incorrect (recruteur)');</script>";
            exit();
        }
    } else {
        echo "<script>alert('Utilisateur non enregistré');</script>";
        exit();
    }
}
?>




<!DOCTYPE html>

<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Recruteur | Jobsy</title>

    <!-- <link href="../css/custom.css" rel="stylesheet" type="text/css"> -->
    <link href="../css/bootstrap.css" rel="stylesheet" type="text/css">
    <link href="../css/color.css" rel="stylesheet" type="text/css">
    <link href="../css/responsive.css" rel="stylesheet" type="text/css">
    <link href="../css/owl.carousel.css" rel="stylesheet" type="text/css">
    <link href="../css/all.min.css" rel="stylesheet" type="text/css">
    <link href="../css/jquery.mCustomScrollbar.css" rel="stylesheet" type="text/css">
    <link href='https://fonts.googleapis.com/css?family=Roboto:400,300,300italic,500,700,900' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" id="css-main" href="../css/codebase.min.css">
</head>



<body>






    <div id="page-container" class="main-content-boxed">
        <!-- Main Container -->
        <main id="main-container">
            <!-- Page Content -->
            <div class="bg-image" style="background-image: url('../images/b4.jpg');">
                <div class="row mx-0 bg-black-op">
                    <div class="hero-static col-md-6 col-xl-6 d-none d-md-flex align-items-md-end">
                        <div class="p-30 invisible" data-toggle="appear">
                            <p class="font-size-h3 font-w600 text-white">
                            <h1 style="color: white;">Job<span style="color: coral;">Sy</span></h1>
                            </p>

                        </div>
                    </div>
                    <div class="hero-static col-md-6 col-xl-6 d-flex align-items-center bg-white invisible" data-toggle="appear" data-class="animated fadeInRight">
                        <div class="content content-full">
                            <!-- Header -->
                            <div class="px-30 py-10">
                                <a class="link-effect font-w700" href="">

                                    <h1 style="color: black;">Recru<span style="color: coral;">teur</span></h1>
                                </a>
                                <h1 class="h3 font-w700 mt-30 mb-10" style="align-items: center; display: flex; display: flex; justify-content: center; text-decoration:underline;">Connexion</h1>
                                <!-- <h2 class="h5 font-w400 text-muted mb-0">Please sign in</h2> -->
                            </div>

                            <form class="js-validation-signin px-30" method="post">
                                <div class="form-group row">
                                    <div class="col-12">
                                        <div class="form-material floating">
                                            <input type="text" class="form-control" required="true" name="email" value="<?php if (isset($_COOKIE['user_login'])) echo $_COOKIE['user_login']; ?>">

                                            <label for="login-username">Email</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-12">
                                       <div class="form-material floating">
                                            <div class="form-material floating" style="display: flex; justify-content: center; align-items:center;">

                                                <input type="password" id="password" class="form-control" name="password" required="true" value="<?php if (isset($_COOKIE["userpassword"])) {
                                                                                                                                                        echo $_COOKIE["userpassword"];
                                                                                                                                                    } ?>">
                                                <span id="togglePassword" style="cursor: pointer;"><i class="fa fa-eye"></i></span>
                                                
                                            </div>
                                            <label for="login-password">Mot de passe</label>





                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="checkbox checkbox-primary">
                                        <input type="checkbox" id="remember" name="remember" <?php if (isset($_COOKIE["user_login"])) { ?> checked <?php } ?> />
                                        <label for="keep_me_logged_in">Se souvenir de moi</label>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-sm btn-hero btn-alt-primary" name="signin">
                                        <i class="fa fa-user mr-10"></i> Connexion
                                    </button>
                                    <div class="mt-30">

                                        <a class="link-effect text-muted mr-10 mb-5 d-inline-block" href="forgot-password.php">
                                            <i class="fa fa-warning mr-5"></i> Mot de passe oublié ?
                                        </a><br>
                                        <a href="employers-signup.php">Pas encore de compte ? Enregistrez-vous !</a><br>
                                        <a href="../index.php">Retour</a>
                                    </div>
                                </div>
                            </form>
                            <!-- END Sign In Form -->
                        </div>
                    </div>
                </div>
            </div>
            <!-- END Page Content -->
        </main>
        <!-- END Main Container -->
    </div>
    <!-- END Page Container -->

















    <!--FOOTER START-->
    <!-- <?php include('includes/footer.php'); ?> -->
    <!--FOOTER END-->

    </div>

    <script src="../js/jquery-1.11.3.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="../js/owl.carousel.min.js"></script>
    <script src="../js/jquery.velocity.min.js"></script>
    <script src="../js/jquery.kenburnsy.js"></script>
    <script src="../js/jquery.mCustomScrollbar.concat.min.js"></script>
    <script src="../js/jquery.noconflict.js"></script>

    <script src="../js/theme-scripts.js"></script>
    <script src="../js/form.js"></script>
    <script src="../js/custom.js"></script>
    <script src="../js/codebase.js"></script>
    <script src="../js/core/js.cookie.min.js"></script>
    <script src="../js/core/jquery.slimscroll.min.js"></script>
    <script src="../js/core/jquery.scrollLock.min.js"></script>
    <script src="../js/core/jquery.appear.min.js"></script>
    <script src="../js/core/jquery.countTo.min.js"></script>
    <script src="../js/core/popper.min.js"></script>
    <script src="../js/plugins/jquery-validation/jquery.validate.min.js"></script>


    <!-- Page JS Code -->
    <script src="../js/pages/op_auth_signin.js"></script>
    <script src="../js/maso.js"></script>

</body>

</html>