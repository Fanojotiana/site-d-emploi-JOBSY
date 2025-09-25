<?php

// ID du recruteur à notifier (récupéré depuis l'offre, par ex.)
$recruteur_id = ...; 

$message = "Un candidat a postulé à votre offre d'emploi.";

// Insère la notif pour le recruteur
$query = "INSERT INTO notifications (user_id, message, is_read) VALUES (?, ?, 0)";
$stmt = $dbh->prepare($query);
$stmt->execute([$recruteur_id, $message]);
