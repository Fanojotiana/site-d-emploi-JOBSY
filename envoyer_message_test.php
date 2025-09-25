<?php
include "function/config.php";
session_start();

// Simule recruteur connecté
$_SESSION['user_id'] = 1; 

// Simule message envoyé à candidat avec id 2
$candidat_id = 2;
$message_notification = "Vous avez reçu un nouveau message d’un recruteur.";

// Insert notification
$query = "INSERT INTO notifications (user_id, message, is_read) VALUES (?, ?, 0)";
$stmt = $dbh->prepare($query);
$stmt->execute([$candidat_id, $message_notification]);

echo "Notification envoyée au candidat #$candidat_id";
