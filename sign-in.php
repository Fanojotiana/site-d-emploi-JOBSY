<?php
session_start();
//Database 
require_once 'function/config.php';
error_reporting(0);
if (isset($_POST['signin'])) {

    //  username/ email et password
    $uname = $_POST['emailmbile'];
    $password = $_POST['password'];
    // Fetch data from database on the basis of username/email and password
    $sql = "SELECT id, FullName, Password FROM tbljobseekers WHERE (EmailId = :usname OR ContactNumber = :usname)";
    $query = $dbh->prepare($sql);
    $query->execute([
        ':usname' => $uname
    ]);
    $results = $query->fetchAll(PDO::FETCH_OBJ);

    if ($query->rowCount() > 0) {
        foreach ($results as $row) {
            $dbhashpass = $row->Password;
            $_SESSION['jsid'] = $row->id;
            $_SESSION['jsfname'] = $row->FullName;
            // $_SESSION['login'] = $row->id;
        }
        //verifying Password
        if (password_verify($password, $dbhashpass)) {
            echo "<script type='text/javascript'> document.location ='my-profile.php'; </script>";
        } else {
            echo "<script>alert('Mot de passe incorrect');</script>";
        }
    }
    //if username or email not found in database
    else {
        echo "<script>alert('Utilisateur non enregistré');</script>";
    }
}
?>

<!DOCTYPE html>

<html>

<head>
    <title>Candidat | JobSy</title>
     <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- <link href="css/custom.css" rel="stylesheet" type="text/css"> -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="css/bootstrap.css" rel="stylesheet" type="text/css">
    <link href="css/color.css" rel="stylesheet" type="text/css">
    <link href="css/responsive.css" rel="stylesheet" type="text/css">
    <link href="css/owl.carousel.css" rel="stylesheet" type="text/css">
    <link href="css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <link href="css/jquery.mCustomScrollbar.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" id="css-main" href="css/codebase.min.css">
    <link href='https://fonts.googleapis.com/css?family=Roboto:400,300,300italic,500,700,900' rel='stylesheet' type='text/css'>
</head>



<body>

    <!--WRAPPER START-->






    <!-- MANOMBOKA ETO -->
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
                                <a class="link-effect font-w700" href="../index.php">

                                    <h1 style="color: black;">Candi<span style="color: coral;">dat</span></h1>
                                </a>
                                <h1 class="h3 font-w700 mt-30 mb-10" style="align-items: center; display: flex; display: flex; justify-content: center; text-decoration:underline;">Connexion</h1>
                                <!-- <h2 class="h5 font-w400 text-muted mb-0">Please sign in</h2> -->
                            </div>

                            <form class="js-validation-signin px-30" method="post">
                                <div class="form-group row">
                                    <div class="col-12">
                                        <div class="form-material floating">
                                            <input type="text" class="form-control" required="true" name="emailmbile" value="">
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
                                            <i class="fa fa-warning mr-5"></i> Mot de passe publié ?
                                        </a><br>
                                        <a href="sign-up.php">Pas encore de compte ? Enregistrez-vous !</a><br>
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

    <!-- MIFARANA ETO -->

    <script src="js/jquery-1.11.3.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/jquery.velocity.min.js"></script>
    <script src="js/jquery.kenburnsy.js"></script>
    <script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
    <script src="js/jquery.noconflict.js"></script>
    <script src="js/theme-scripts.js"></script>
    <script src="js/form.js"></script>
    <script src="js/custom.js"></script>




    <script src="js/codebase.js"></script>
    <script src="js/core/js.cookie.min.js"></script>
    <script src="js/core/jquery.slimscroll.min.js"></script>
    <script src="js/core/jquery.scrollLock.min.js"></script>
    <script src="js/core/jquery.appear.min.js"></script>
    <script src="js/core/jquery.countTo.min.js"></script>
    <script src="js/core/popper.min.js"></script>
    <script src="js/plugins/jquery-validation/jquery.validate.min.js"></script>


    <!-- Page JS Code -->
    <script src="js/pages/op_auth_signin.js"></script>
    <script src="js/maso.js"></script>

</body>

</html>