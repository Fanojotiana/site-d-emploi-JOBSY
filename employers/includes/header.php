<?php
// Notification start


// Initialiser la variable user_id
$user_id = 0;

// Vérifier quelle session est active (candidat ou recruteur)
if (isset($_SESSION['jsid'])) {
    $user_id = $_SESSION['jsid']; // Candidat
} elseif (isset($_SESSION['emplogin'])) {
    $user_id = $_SESSION['emplogin']; // Recruteur
}

// DEBUG (à retirer après test)
$query = "SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0";
$stmt = $dbh->prepare($query);
$stmt->execute([$user_id]);
$unread_count = $stmt->fetchColumn();

// echo "Notifications non lues : " . $unread_count;





// Notification end


?>
<style>
  .notif-container {
    position: relative;
    display: inline-block;
  }

  .notif-bell {
    position: relative;
    font-size: 20px;
    cursor: pointer;
  }

  .notif-count {
    position: absolute;
    top: -8px;
    right: -10px;
    background-color: red;
    color: white;
    font-size: 12px;
    padding: 2px 6px;
    border-radius: 50%;
    font-weight: bold;
  }

  .notif-dropdown {
    display: none;
    position: absolute;
    right: 0;
    top: 30px;
    width: 320px;
    background-color: white;
    border: 1px solid #ccc;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
    border-radius: 8px;
    overflow: hidden;
    z-index: 100;
    max-height: 400px;
    overflow-y: auto;
  }

  .notif-dropdown ul {
    list-style: none;
    padding: 0;
    margin: 0;
  }

  .notif-dropdown li {
    padding: 12px 15px;
    border-bottom: 1px solid #eee;
    font-size: 14px;
    cursor: pointer;
    transition: background 0.2s;
  }

  .notif-dropdown li:hover {
    background-color: #f5f5f5;
  }
</style>
<header id="header">
  <div class="container">
    <div class="navigation-col">
      <nav class="navbar navbar-inverse">
        <div class="navbar-header">
          <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>

          <p class="" logo-text infinite-pulse"" style="color:black; font-size: 4rem; position:absolute;top:1.5rem"><strong>Job</strong><span class="accent infinite-glow" style="color:coral;"><strong>Sy</strong></span></p>
        </div>

        <ul class="nav navbar-nav" style=" width: 100%; display:flex; justify-content: center; align-items: center;" id="nav">
          <?php if (!empty($_SESSION['emplogin'])): ?>
            <li><a style="background-color: coral; border-radius: 8px; padding:10px 14px 14px 14px ;  color : #fff;" href="#">Emplois</a>
              <ul>
                <li><a href="post-job.php">Poster un emploi</a></li>
                <li><a href="job-listing.php">Liste d'emploi</a></li>
              </ul>
            </li>
            <li><a href="#">Liste des candidats</a>
              <ul>
                <li><a href="new-candidates.php">Nouveau candidat</a></li>
                <li><a href="sort-listed-candidates.php">Candidats préselectionnés</a></li>
                <li><a href="hired-candidates.php">Candidats embauchés</a></li>
                <li><a href="rejected-candidates.php">Candidats rejetés</a></li>
                <li><a href="candidates-listings.php">Tous les candidats</a></li>
              </ul>
            </li>
            <li><a href="candidates-reports.php">Rapport</a></li>
          <?php else: ?>
            <li><a href="../index.php">Home</a></li>
            <li><a href="../A_propos.php">A propos</a></li>
            <li><a href="../contact.php">Contact </a></li>
          <?php endif; ?>
        </ul>
      </nav>
    </div>
  </div>




  <div class="user-option-col" style="display: flex; align-items: center; justify-content: center;">
    <!-- nottification -->

  <!-- Icône de notification -->
<li class="nav-item dropdown">
    <a href="#" id="notifDropdown" class="nav-link dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
        🔔
        <span class="notif-count badge badge-danger">
            <?= $unread_count ?? 0 ?>
        </span>
    </a>
    <ul class="dropdown-menu dropdown-menu-right" id="notif-list" style="max-height: 300px; overflow-y: auto;">
        <!-- Les notifications seront chargées dynamiquement avec JS depuis load_notifications.php -->
        <li class="dropdown-item text-muted">Chargement...</li>
    </ul>
</li>





    <!-- nottification END-->
    <div class="thumb">
      <div class="dropdown">
        <?php
        if (!empty($_SESSION['emplogin'])) {
          //Getting Employer Id
          $empid = $_SESSION['emplogin'];

          // Fetching Company Logo
          $sql = "SELECT CompnayLogo FROM tblemployers WHERE id=:eid";
          $query = $dbh->prepare($sql);
          $query->bindParam(':eid', $empid, PDO::PARAM_STR);
          $query->execute();
          $results = $query->fetchAll(PDO::FETCH_OBJ);

          if ($query->rowCount() > 0) {
            foreach ($results as $result) {
        ?>
              <button class="btn btn-default dropdown-toggle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                <img style="border-radius: 25px; border: 1px solid coral;" src="employerslogo/<?php echo htmlentities($result->CompnayLogo) ?>" alt="Company Logo" width="44" height="44" style="border: solid 1px #000000;">
              </button>
        <?php
            }
          }
        }
        ?>
        <ul class="dropdown-menu" aria-labelledby="dropdownMenu1">
          <?php if (!empty($_SESSION['emplogin'])): ?>
            <li><a href="edit-profile.php">Gérer le compte</a></li>
            <li><a href="change-password.php">Modifier le mot de passe </a></li>
            <li><a href="logout.php">Déconnexion</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </div>
</header>
<script>
document.getElementById('notifDropdown').addEventListener('click', function (e) {
    e.preventDefault();
    fetch('load_notifications.php')
        .then(response => response.text())
        .then(data => {
            document.getElementById('notif-list').innerHTML = data;
        });
});
</script>
