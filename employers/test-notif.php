<?php
session_start();
include "includes/config.php";

// On simule un user à notifier
$user_id_to_notify = 5; // Remplace par un user existant dans ta table users

$message = "Notification test insérée à " . date('Y-m-d H:i:s');

$query = "INSERT INTO notifications (user_id, message, is_read) VALUES (?, ?, 0)";
$stmt = $dbh->prepare($query);

if ($stmt->execute([$user_id_to_notify, $message])) {
    echo "Notification insérée avec succès !";
} else {
    echo "Erreur lors de l'insertion de la notification.";
}
