<?php 
require_once 'function/config.php';

if (!empty($_POST["emailid"])) {
    $email = $_POST["emailid"];
    exit();

    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        echo "erreur : Email invalide.";
    } else {
        $sql = "SELECT EmailId FROM tbljobseekers WHERE EmailId = :email";
        $query = $dbh->prepare($sql);
        $query->execute([':email' => $email]);
        $results = $query->fetchAll(PDO::FETCH_OBJ);
        
        if ($query->rowCount() > 0) {
            echo "<span style='color:red'> Email existant.</span>";
            echo "<script>$('#submit').prop('disabled',true);</script>";
        } else {
            echo "<span style='color:green'> Email ok.</span>";
            echo "<script>$('#submit').prop('disabled',false);</script>";
        }
    }
}

