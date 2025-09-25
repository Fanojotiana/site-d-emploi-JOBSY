<?php
include "function/config.php";
session_start();



// Simule candidat connecté (à faire seulement pour test)
// Ici on met la clé que tu utilises réellement dans ta session :
$_SESSION['jsid'] = 2;

$user_id = $_SESSION['jsid'];

$query = "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $dbh->prepare($query);
$stmt->execute([$user_id]);
$notifications = $stmt->fetchAll();
?>
<h2>Notifications du candidat (user_id=<?= htmlspecialchars($user_id) ?>)</h2>
<ul>
<?php foreach ($notifications as $notif): ?>
    <li style="<?= $notif['is_read'] ? 'color:gray' : 'font-weight:bold' ?>">
        <?= htmlspecialchars($notif['message']) ?> - <?= htmlspecialchars($notif['created_at']) ?>
    </li>
<?php endforeach; ?>
</ul>

