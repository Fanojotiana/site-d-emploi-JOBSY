<?php
session_start();
include "function/config.php";

$user_id = $_SESSION['jsid'] ?? 0;

$query = "SELECT * FROM notifications WHERE user_id = ? AND is_read = 0 ORDER BY created_at DESC";
$stmt = $dbh->prepare($query);
$stmt->execute([$user_id]);
$notifications = $stmt->fetchAll();

foreach ($notifications as $notif): ?>
  <li class="notif-item" data-id="<?= $notif['id'] ?>">
    <?= htmlspecialchars($notif['message']) ?> <br>
    <small style="color:gray"><?= htmlspecialchars($notif['created_at']) ?></small>
  </li>
<?php endforeach; ?>
