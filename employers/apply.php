<?php
include "includes/config.php";
session_start();

$candidat_id = $_SESSION['jsid']; // ID du candidat connecté
$job_id = $_POST['job_id'];       // ID de l'offre d'emploi
// récupérer le recruteur associé à cette offre
$query = "SELECT recruteur_id FROM jobs WHERE id = $job_id";
$stmt = $dbh->query($query);
$recruteur = $stmt->fetch();

if ($recruteur) {
    $recruteur_id = $recruteur['recruteur_id'];
    $message = "Un candidat a postulé à votre offre (ID #$job_id)";

    $query = "INSERT INTO notifications (user_id, message, is_read, created_at) VALUES ($recruteur_id, '$message', 0, NOW())";
    $dbh->query($query);
}
