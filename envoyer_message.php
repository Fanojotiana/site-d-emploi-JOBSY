<?php 
// envoyer_message.php
include "function/config.php";
session_start();

$recruteur_id = $_SESSION['user_id'] ?? 0;
$candidat_id = $_POST['candidat_id'] ?? 0;

$message_notification = "Vous avez reçu un nouveau message d’un recruteur.";
$query = "INSERT INTO notifications (user_id, message, is_read) VALUES (?, ?, 0)";
$stmt = $dbh->prepare($query);
$stmt->execute([$candidat_id, $message_notification]);

header("Location: confirmation.php");
exit();
