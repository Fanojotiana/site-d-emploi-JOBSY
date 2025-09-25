<?php
session_start();
//Database Configuration File
require_once 'function/config.php';
error_reporting(0);
if (isset($_POST['signup'])) {
    //Getting Post Values
    $fname = $_POST['fullname'];
    $emaill = $_POST['emailid'];
    $cnumber = $_POST['contactnumber'];
    //Password hashing
    $password = $_POST['jspassword'];
    $options = ['cost' => 12];
    $hashedpass = password_hash($password, PASSWORD_BCRYPT, $options);
    //getting logo
    $logo = $_FILES["resume"]["name"];
    // get the image extension
    $extension = substr($logo, strlen($logo) - 4, strlen($logo));
    // allowed extensions
    $allowed_extensions = array(".pdf", "docx", ".doc");
    // Validation for allowed extensions .in_array() function searches an array for a specific value.
    if (!in_array($extension, $allowed_extensions)) {
        echo "<script>alert('Format invalide');</script>";
    } else {
        //rename the image file
        $resumename = md5($logo) . time() . $extension;
        // Code for move image into directory
        move_uploaded_file($_FILES["resume"]["tmp_name"], "CV_candidat/" . $resumename);

        // Query for validation of  email-id
        $ret = "SELECT * FROM tbljobseekers WHERE (EmailId = :uemail OR ContactNumber = :cnumber)";
        $queryt = $dbh->prepare($ret);
        $queryt->execute([
            ':uemail' => $emaill,
            ':cnumber' => $cnumber
        ]);
        $results = $queryt->fetchAll(PDO::FETCH_OBJ);

        if ($queryt->rowCount() == 0) {
            // Query for Insertion
            $isactive = 1;
            $sql = "INSERT INTO tbljobseekers(FullName, EmailId, ContactNumber, Password, Resume, IsActive) 
        VALUES (:fname, :emaill, :cnumber, :hashedpass, :resumename, :isactive)";
            $query = $dbh->prepare($sql);
            $query->execute([
                ':fname' => $fname,
                ':emaill' => $emaill,
                ':cnumber' => $cnumber,
                ':hashedpass' => $hashedpass,
                ':resumename' => $resumename,
                ':isactive' => $isactive,
            ]);

            $lastInsertId = $dbh->lastInsertId();
            if ($lastInsertId) {
                $msg = "Enregistrement effectué";
            } else {
                $error = "Erreur";
            }
        } else {
            $error = "Email ou numéro de télephone existant";
        }
    }
}
?>

<!DOCTYPE html>

<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Candidat | JobSy</title>

    <!-- <link href="css/custom.css" rel="stylesheet" type="text/css"> -->
    <link href="css/bootstrap.css" rel="stylesheet" type="text/css">
    <link href="css/color.css" rel="stylesheet" type="text/css">
    <link href="css/responsive.css" rel="stylesheet" type="text/css">
    <link href="css/owl.carousel.css" rel="stylesheet" type="text/css">
    <link href="css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <link href="css/jquery.mCustomScrollbar.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" id="css-main" href="css/codebase.min.css">
    <link href='https://fonts.googleapis.com/css?family=Roboto:400,300,300italic,500,700,900' rel='stylesheet' type='text/css'>
    <script>
        function useremailAvailability() {

            jQuery.ajax({
                url: "check_availability.php",
                data: 'emailid=' + $("#emailid").val(),
                type: "POST",
                success: function(data) {
                    $("#user-emailavailability-status").html(data);
                },
                error: function() {}
            });
        }
    </script>
</head>



<body>

    <!--WRAPPER START-->






    <!-- MANOMBOKA ETO -->
    <div id="page-container" class="main-content-boxed">


        <!-- Main Container -->
        <main id="main-container">
            <!--Success and error message -->
            <?php if (@$error) { ?><div class="errorWrap">
                    <strong>ERREUR</strong> : <?php echo htmlentities($error); ?>
                </div><?php } ?>

            <?php if (@$msg) { ?><div class="succMsg">
                    <strong>Succès</strong> : <?php echo htmlentities($msg); ?>
                </div><?php } ?>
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
                                <h1 class="h3 font-w700 mt-30 mb-10" style="align-items: center; display: flex; display: flex; justify-content: center; text-decoration:underline;">Enregistrement</h1>
                                <!-- <h2 class="h5 font-w400 text-muted mb-0">Please sign in</h2> -->
                            </div>

                            <form name="empsignup" enctype="multipart/form-data" method="post" class="js-validation-signin px-30" method="post">
                                <div class="form-group row">
                                    <div class="col-12">
                                        <div class="form-material floating">
                                            <input type="text" class="form-control" required autocomplete="off" name="fullname" value="">
                                            <label>Nom complet</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-12">
                                        <div class="form-material floating">
                                            <input type="email" class="form-control" required="true" name="emailid" autocomplete="off" value="" required>
                                            <label>Email</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-12">
                                        <div class="form-material floating">
                                            <input type="text" class="form-control" required="true" name="contactnumber" autocomplete="off" value="" required>
                                            <label>Téléphone</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-12">
                                        <div class="form-material floating">
                                            <input type="password" class="form-control" autocomplete="off" name="jspassword" required>

                                            <label>Mot de passe</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-12">

                                        <input type="file" id="remember" name="resume" required>

                                        <label>Résumé <span style="color:red">*</span> <span style="font-size:12px;">( Pdf et document autorisés)</span></label>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <button type="submit" class="btn btn-sm btn-hero btn-alt-primary" name="signup" id="submit" value="sign up">
                                        <i class="fa fa-user mr-10"></i> Enregistrez
                                    </button>
                                    <div class="mt-30">

                                        <a href="sign-in.php">Avez-vous déja un compte ? Connectez-vous !</a><br>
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

</body>

</html>