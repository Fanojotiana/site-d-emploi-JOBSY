<?php
// session_start();
if (!isset($_SESSION['lang']) && isset($_COOKIE['lang'])) {
  $_SESSION['lang'] = $_COOKIE['lang'];
}
// var_dump($_SESSION);
// Notification start


$user_id = $_SESSION['jsid'] ?? 0;

// Compter les notifications non lues
$query = "SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0";
$stmt = $dbh->prepare($query);
$stmt->execute([$user_id]);
$unread_count = $stmt->fetchColumn();

// Récupérer les dernières notifications (facultatif)
$query = "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 5";
$stmt = $dbh->prepare($query);
$stmt->execute([$user_id]);
$notifications = $stmt->fetchAll();

// Notification end


?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="../css/dom&bom.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <title>JobSy</title>
</head>
<style>
  .user-option-col {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    padding: 10px;
  }

  .user-option-col .thumb {
    display: flex;
    align-items: center;
    gap: 15px;
  }

  @media (max-width: 768px) {
    .logo-text {
      font-size: 2.5rem !important;
      top: 0.8rem !important;
    }

    #navbar {
      text-align: left !important;
    }

    .navbar-nav li a {
      padding: 10px 15px;
      display: block;
    }

    .user-option-col {
      justify-content: center;
      flex-direction: column;
      gap: 10px;
    }
  }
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
  box-shadow: 0 2px 10px rgba(0,0,0,0.15);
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

<body>

  <header id="header">
    <div class="container">
      <!-- NAVIGATION START -->
      <div class="navigation-col">
        <nav class="navbar navbar-inverse">
          <div class="navbar-header">
            <button style="z-index:1000;" type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar">
              <span class="sr-only">Toggle navigation</span>
              <span class="icon-bar"></span>
              <span class="icon-bar"></span>
              <span class="icon-bar"></span>
            </button>
            <p class="logo-text infinite-pulse" style="color:black; font-size: 4rem; position:absolute;top:1.5rem">
              <strong>Job</strong><span class="accent infinite-glow" style="color:coral;"><strong>Sy</strong></span>
            </p>
          </div>
          <div id="navbar" class="collapse navbar-collapse" style="text-align: center;">
            <ul class="nav navbar-nav" id="nav">
              <li><a class="active" style="background-color: coral; border-radius: 8px; padding:10px 14px 14px 14px ; color : #fff;" href="index.php" data-i18n="home">Accueil</a></li>
              <?php if (empty($_SESSION['jsid'])) { ?>
                <li><a href="sign-up.php" data-i18n="signup">S'inscrire</a></li>
                <li><a href="employers/emp-login.php" data-i18n="jobs">Emplois</a></li>
                <!-- <li class="hidde"><a href="admin/index.php">Admin</a></li> -->
              <?php } else { ?>
                <li><a href="applied-jobs.php">Historique des emplois</a></li>
              <?php } ?>
              <li><a href="A_propos.php" data-i18n="about">A propos</a></li>
              <li><a href="contact.php" data-i18n="contact">Contact</a></li>
            </ul>
          </div>
        </nav>
      </div>
      <!-- NAVIGATION END -->
    </div>

    <!-- USER OPTION COLUMN START -->
    <div class="user-option-col">
      <div class="thumb" style="display: flex; align-items: center; gap: 10px; margin-right: 2rem;">

        <!-- nottification -->

        <!-- <div style="float:right;">
            🔔 (<?= $unread_count ?>)
            <div style="background:#fff;color:#000;padding:10px;position:absolute;">
              <ul style="list-style:none;padding:0;margin:0;">
                <?php if (count($notifications) === 0): ?>
                  <li></li>
                <?php else: ?>
                  <?php foreach ($notifications as $notif): ?>
                    <li style="<?= $notif['is_read'] ? 'color:gray' : 'font-weight:bold' ?>">
                      <?= htmlspecialchars($notif['message']) ?>
                    </li>
                  <?php endforeach; ?>
                <?php endif; ?>
              </ul>
            </div>
          </div> -->

        <!-- <div id="notif-icon" style="cursor:pointer; position: relative;">
          🔔
          <span id="notif-count" style="color:red; font-weight:bold; position: absolute; top: -8px; right: -8px;">
            <?= $unread_count ?>
          </span>
        </div>

    
        <div id="notif-list" style="display:none; position:absolute; background:#fff; border:1px solid #ccc; width: 300px; max-height: 400px; overflow-y: auto; z-index: 100;">
          <ul>
            <?php foreach ($notifications as $notif): ?>
              <li style="<?= $notif['is_read'] ? 'color:gray' : 'font-weight:bold' ?>">
                <?= htmlspecialchars($notif['message']) ?> - <?= htmlspecialchars($notif['created_at']) ?>
              </li>
            <?php endforeach; ?>
          </ul>
        </div> -->


        <!-- Container pour la notification -->
        <div class="notif-container">
          <!-- Icône -->
          <div id="notif-icon" class="notif-bell">
            🔔
            <span id="notif-count" class="notif-count"><?= $unread_count ?></span>
          </div>

          <!-- Dropdown -->
          <div id="notif-list" class="notif-dropdown">
            <ul id="notif-items">
              <!-- Notifications chargées dynamiquement ici -->
            </ul>
          </div>
        </div>






        <!-- nottification END-->


        <!-- Langue -->
        <div class="lang-selector">
          <div class="dropdown" style="z-index: 1000;">
            <button class="btn btn-default dropdown-toggle" type="button" id="langMenu" data-toggle="dropdown">
              <img id="currentFlag" src="/images/drapeau/france.webp" width="24" height="16" alt="Langue">
            </button>
            <ul class="dropdown-menu dropdown-menu-right" aria-labelledby="langMenu">
              <li><a href="#" onclick="setLang('fr')"><img src="/images/drapeau/france.webp" width="24" height="16"> Français</a></li>
              <li><a href="#" onclick="setLang('en')"><img src="/images/drapeau/brit.webp" width="24" height="16"> English</a></li>
              <li><a href="#" onclick="setLang('es')"><img src="/images/drapeau/espagnol.png" width="24" height="16"> Español</a></li>
            </ul>
          </div>
        </div>

        <!-- Avatar utilisateur -->
        <div class="dropdown" style="z-index: 1000;">
          <?php if (empty($_SESSION['jsid'])) { ?>
            <button class="btn btn-default dropdown-toggle" type="button" id="dropdownMenu1" data-toggle="dropdown">
              <img style="border-radius: 25px;" src="images/avatar5.png" width="40" height="40">
            </button>
            <ul class="dropdown-menu" aria-labelledby="dropdownMenu1">
              <li><a href="employers/emp-login.php">Recruteurs</a></li>
              <li><a href="sign-in.php">Candidats</a></li>
            </ul>
            <?php } else {
            $uid = $_SESSION['jsid'];
            $sql = "SELECT * from tbljobseekers where id='$uid'";
            $query = $dbh->prepare($sql);
            $query->execute();
            $results = $query->fetchAll(PDO::FETCH_OBJ);
            if ($query->rowCount() > 0) {
              foreach ($results as $row) { ?>
                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown">
                  <img src="images/<?php echo $row->ProfilePic ?: 'account.png'; ?>" width="40" height="40">
                </button>
                <ul class="dropdown-menu custom-dropdown">
                  <li><a href="my-profile.php"><i class="fa fa-user"></i> Mon profil</a></li>
                  <li><a href="change-password.php"><i class="fa fa-lock"></i> Changer le mot de passe</a></li>
                  <li><a href="profile.php"><i class="fa fa-edit"></i> Modifier mon profil</a></li>
                  <li><a href="logout.php"><i class="fa fa-sign-out"></i> Déconnexion</a></li>
                </ul>
          <?php }
            }
          } ?>
        </div>
      </div>
    </div>
    <!-- USER OPTION COLUMN END -->




    <!-- Scripts de gestion des langues -->
    <script>
      const flagMap = {
        'fr': '/images/drapeau/france.webp',
        'en': '/images/drapeau/brit.webp',
        'es': '/images/drapeau/espagnol.png'
      };

      function updateFlag(lang) {
        const flagImg = document.getElementById('currentFlag');
        if (flagImg && flagMap[lang]) {
          flagImg.src = flagMap[lang];
        }
      }

      async function loadLanguage(lang) {
        try {
          const response = await fetch(`lang/${lang}.json`);
          const translations = await response.json();
          document.querySelectorAll('[data-i18n]').forEach(el => {
            const key = el.getAttribute('data-i18n');
            if (translations[key]) el.textContent = translations[key];
          });
          localStorage.setItem('lang', lang);
          document.cookie = `lang=${lang}; path=/`;
          updateFlag(lang);
        } catch (err) {
          console.error("Erreur chargement langue :", err);
        }
      }

      function setLang(lang) {
        loadLanguage(lang);
      }

      document.addEventListener('DOMContentLoaded', () => {
        const lang = localStorage.getItem('lang') || (document.cookie.match(/lang=([^;]+)/)?.[1]) || 'fr';
        loadLanguage(lang);
      });
    </script>
    <script>
document.getElementById('notif-icon').addEventListener('click', function () {
  const list = document.getElementById('notif-list');

  // Toggle affichage
  list.style.display = list.style.display === 'block' ? 'none' : 'block';

  // Charger les notifications seulement si le dropdown est affiché
  if (list.style.display === 'block') {
    fetch('load_notifications.php')
      .then(response => response.text())
      .then(html => {
        document.getElementById('notif-items').innerHTML = html;

        // Attache les événements de clic
        document.querySelectorAll('.notif-item').forEach(item => {
          item.addEventListener('click', function () {
            const id = this.getAttribute('data-id');
            fetch('mark_read.php?id=' + id)
              .then(() => {
                this.remove(); // retirer visuellement
                const countElem = document.getElementById('notif-count');
                let count = parseInt(countElem.textContent);
                if (count > 1) countElem.textContent = count - 1;
                else countElem.style.display = 'none';
              });
          });
        });
      });
  }
});
</script>




</body>

</html>