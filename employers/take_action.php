<?php
session_start();
include('includes/config.php');
error_reporting(0);

if (strlen($_SESSION['emplogin']) == 0) {
  header('location:logout.php');
  exit;
}

$jobid  = $_GET['jobid'] ?? '';
$jsid   = $_GET['jsid']  ?? '';
$success = false;                     // ← flag succès

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if ($jobid && $jsid) {
    $status = $_POST['status']  ?? '';
    $msg    = $_POST['message'] ?? '';

    if ($status && $msg) {
      /* INSERT tblmessage */
      $sql = "INSERT INTO tblmessage(JobID,UserID,Message,Status)
                    VALUES(:jobid,:jsid,:msg,:status)";
      $q = $dbh->prepare($sql);
      $q->execute([
        ':jobid' => $jobid,
        ':jsid' => $jsid,
        ':msg' => $msg,
        ':status' => $status
      ]);

      /* UPDATE tblapplyjob */
      $sql1 = "UPDATE tblapplyjob SET Status=:status
                     WHERE JobId=:jobid AND UserId=:jsid";
      $q1 = $dbh->prepare($sql1);
      $q1->execute([
        ':status' => $status,
        ':jobid' => $jobid,
        ':jsid' => $jsid
      ]);

      $success = true;          // ← tout OK
    }
  }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Take Action</title>
  <style>
    body {
      font-family: Arial, Helvetica, sans-serif;
      margin: 0;
      padding: 2rem;
      background: #f5f5f5
    }

    .container {
      background: #fff;
      padding: 2rem;
      border-radius: 8px;
      max-width: 480px;
      margin: auto;
      box-shadow: 0 4px 16px rgba(0, 0, 0, .15)
    }
  </style>
</head>

<body>
  <div class="container">
    <h2>Take Action</h2>

    <form id="actionForm" method="post">
      <label>Message :</label>
      <textarea name="message" rows="5" required style="width:100%"><?=
                                                                    isset($_POST['message']) ? htmlentities($_POST['message']) : '' ?></textarea>

      <label>Status :</label>
      <select name="status" required style="width:100%;padding:.4rem">
        <option value="">Select option</option>
        <option value="Sort Listed" <?= (($_POST['status'] ?? '') == 'Sort Listed') ? 'selected' : '' ?>>Préselectionner</option>
        <option value="Hired" <?= (($_POST['status'] ?? '') == 'Hired') ? 'selected' : '' ?>>Embauché</option>
        <option value="Rejected" <?= (($_POST['status'] ?? '') == 'Rejected') ? 'selected' : '' ?>>Rejecté</option>
      </select>

      <div style="margin-top:1.5rem;text-align:right">
        <button class="btn btn-success" type="submit">Valider</button>
      </div>
    </form>
  </div>

  <?php if ($success): ?>
    <script>
      alert('Envoyé avec succès !');
      if (window.opener && !window.opener.closed) {
        window.opener.postMessage('action-done', '*'); // recharge la page parente
      }
      window.close(); // ferme la popup
    </script>



  <?php endif; ?>

</body>

</html>