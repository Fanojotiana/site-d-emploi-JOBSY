<?php
session_start();
include "function/config.php";

$user_id = $_SESSION['jsid'] ?? 0;
$notif_id = (int)($_GET['id'] ?? 0);

if ($user_id && $notif_id) {
    $query = "UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?";
    $stmt = $dbh->prepare($query);
    $stmt->execute([$notif_id, $user_id]);
}
