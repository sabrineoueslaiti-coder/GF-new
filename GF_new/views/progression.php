<?php
// views/progression.php — Ma progression
// Variables : $user (array), $formations (array)

$initiales   = strtoupper(substr($user['prenom'],0,1) . substr($user['nom'],0,1));
$nom_complet = htmlspecialchars($user['prenom'] . ' ' . $user['nom']);
$iid         = $user['id'];
$progressions = [40, 15, 0, 75, 100];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ma Progression | Learn · Build · Scale</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="dashboard-topbar">
  <a href="index.php" class="topbar-logo"><span class="logo-dot"></span> Learn · Build · Scale</a>
  <nav class="topbar-nav">
    <a href="index.php?page=formations">Formations</a>
    <a href="index.php?page=espace&inscription_id=<?= $iid ?>">Mon espace</a>
  </nav>
</div>

<div class="dashboard-layout">
  <aside class="sidebar">
    <div class="sidebar-section">Navigation</div>
    <a href="index.php?page=espace&inscription_id=<?= $iid ?>"       class="sidebar-link"><i class="fas fa-th-large"></i> Tableau de bord</a>
    <a href="index.php?page=espace&inscription_id=<?= $iid ?>"       class="sidebar-link"><i class="fas fa-graduation-cap"></i> Mes cours</a>
    <a href="index.php?page=progression&inscription_id=<?= $iid ?>"  class="sidebar-link active"><i class="fas fa-chart-line"></i> Ma progression</a>
    <a href="index.php?page=certificats&inscription_id=<?= $iid ?>"  class="sidebar-link"><i class="fas fa-certificate"></i> Mes certificats</a>
    <div class="sidebar-section">Compte</div>
    <a href="index.php?page=profil&inscription_id=<?= $iid ?>" class="sidebar-link"><i class="fas fa-user"></i> Mon profil</a>
  </aside>

  <main class="main-content">
    <h1>Ma Progression</h1>
    <p class="subtitle">Suivez votre avancement dans chaque formation.</p>

    <?php if (empty($formations)): ?>
    <div class="alert alert-error">
      <i class="fas fa-info-circle"></i>
      Aucune formation active. <a href="index.php?page=formations" style="color:#2D6DFF;font-weight:700;">Découvrir nos formations →</a>
    </div>
    <?php else: ?>
    <?php foreach ($formations as $idx => $f):
      $prog = $progressions[$idx % count($progressions)];
      $chapitres = ['Introduction au domaine','Fondamentaux pratiques','Projets guidés','Cas d\'usage réels','Évaluation finale'];
    ?>
    <div class="progression-card">
      <h3><?= htmlspecialchars($f['titre']) ?></h3>
      <p class="prog-meta"><?= htmlspecialchars($f['duree']) ?> · <?= htmlspecialchars($f['niveau']) ?></p>
      <div class="progress-bar-wrap" style="margin-bottom:8px;">
        <div class="progress-bar-fill" style="width:<?= $prog ?>%;"></div>
      </div>
      <p class="progress-text" style="margin-bottom:20px;"><?= $prog ?>% complété</p>
      <div class="prog-chapters">
        <?php foreach ($chapitres as $ci => $ch):
          $done = ($ci / count($chapitres) * 100) <= $prog;
        ?>
        <div class="prog-chapter <?= $done ? 'done' : '' ?>">
          <span class="chap-num"><?= $ci+1 ?>.</span>
          <i class="fas <?= $done ? 'fa-check-circle' : 'fa-circle' ?>"></i>
          <span><?= htmlspecialchars($ch) ?></span>
          <?php if ($done): ?><span style="margin-left:auto;font-size:12px;color:#16C47F;font-weight:700;">Terminé</span><?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
  </main>
</div>
</body>
</html>
