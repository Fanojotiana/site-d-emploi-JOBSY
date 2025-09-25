<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $sql = "SELECT ID FROM tbladmin WHERE UserName = :username AND Password = :password";
    $query = $dbh->prepare($sql);
    $query->execute([
        ':username' => $username,
        ':password' => $password
    ]);

    $results = $query->fetchAll(PDO::FETCH_OBJ);

    if ($query->rowCount() > 0) {
        foreach ($results as $result) {
            $_SESSION['jpaid'] = $result->ID;
        }

        if (!empty($_POST["remember"])) {
            //COOKIES for username
            setcookie("user_login", $_POST["username"], time() + (10 * 365 * 24 * 60 * 60));
            //COOKIES for password
            setcookie("userpassword", $_POST["password"], time() + (10 * 365 * 24 * 60 * 60));
        } else {
            if (isset($_COOKIE["user_login"])) {
                setcookie("user_login", "");
                if (isset($_COOKIE["userpassword"])) {
                    setcookie("userpassword", "");
                }
            }
        }
        $_SESSION['login'] = $_POST['username'];
        echo "<script type='text/javascript'> document.location ='dashboard.php'; </script>";
    } else {
        echo "<script>alert('Invalid Details');</script>";
    }
}

?>
<!DOCTYPE html>
<html lang="en" class="no-focus"> <!--<![endif]-->

<head>
    <title>Job Portal - Recruteur</title>
    <link rel="stylesheet" id="css-main" href="assets/css/codebase.min.css">


</head>

<body>

    <div id="page-container" class="main-content-boxed">
        <!-- Main Container -->
        <main id="main-container">
            <!-- Page Content -->
            <div class="bg-image" style="background-image: url('assets/img/photos/photo34@2x.jpg');">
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
                                            <input type="text" class="form-control" required="true" name="username" value="<?php if (isset($_COOKIE["user_login"])) {
                                                                                                                                echo $_COOKIE["user_login"];
                                                                                                                            } ?>">
                                            <label for="login-username">Pseudo</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-12">
                                        <div class="form-material floating">
                                            <input type="password" class="form-control" name="password" required="true" value="<?php if (isset($_COOKIE["userpassword"])) {
                                                                                                                                    echo $_COOKIE["userpassword"];
                                                                                                                                } ?>">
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
                                    <button type="submit" class="btn btn-sm btn-hero btn-alt-primary" name="login">
                                        <i class="si si-login mr-10"></i> Connexion
                                    </button>
                                    <div class="mt-30">

                                        <a class="link-effect text-muted mr-10 mb-5 d-inline-block" href="forgot-password.php">
                                            <i class="fa fa-warning mr-5"></i> Mot de passe publié ?
                                        </a>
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
    <script src="assets/js/plugins/jquery-validation/jquery.validate.min.js"></script>

    <!-- Page JS Code -->
    <script src="assets/js/pages/op_auth_signin.js"></script>
</body>

</html>