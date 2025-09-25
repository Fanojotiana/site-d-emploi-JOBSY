<?php
// postuler.php
include "function/config.php";
session_start();

$candidat_id = $_SESSION['user_id'] ?? 0;
$recruteur_id = $_POST['recruteur_id'] ?? 0;

$message_notification = "Un candidat a postulé à votre offre.";
$query = "INSERT INTO notifications (user_id, message, is_read) VALUES (?, ?, 0)";
$stmt = $dbh->prepare($query);
$stmt->execute([$recruteur_id, $message_notification]);

header("Location: confirmation.php");
exit();
