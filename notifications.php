<?php
// notifications.php
include "function/config.php";
session_start();



$user_id = $_SESSION['jsid'] ?? 0;

if (isset($_GET['read_id'])) {
    $id = (int) $_GET['read_id'];
    $query = "UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?";
    $stmt = $dbh->prepare($query);
    $stmt->execute([$id, $user_id]);
    header("Location: notifications.php");
    exit();
}

$query = "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $dbh->prepare($query);
$stmt->execute([$user_id]);
$notifications = $stmt->fetchAll();

?>
<h2>Mes notifications</h2>
<ul>
<?php foreach ($notifications as $notif): ?>
    <li>
        <strong><?= htmlspecialchars($notif['message']) ?></strong>
        <br>
        <?= $notif['created_at'] ?>
        <?php if (!$notif['is_read']): ?>
            - <a href="?read_id=<?= $notif['id'] ?>">Marquer comme lu</a>
        <?php endif; ?>
    </li>
<?php endforeach; ?>
</ul>
