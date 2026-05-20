<?php
// views/certificats.php — Mes Certificats
// Variables : $user (array), $formations (array), $iid (int)

$initiales   = strtoupper(substr($user['prenom'],0,1) . substr($user['nom'],0,1));
$nom_complet = htmlspecialchars($user['prenom'] . ' ' . $user['nom']);
$iid         = $user['id'];

$niveau_colors = [
    'Débutant'      => ['bg'=>'#E8F4FD','text'=>'#54A6FF'],
    'Intermédiaire' => ['bg'=>'#EDE8FD','text'=>'#7B61FF'],
    'Avancé'        => ['bg'=>'#E6F9F2','text'=>'#16C47F'],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mes Certificats | Learn · Build · Scale</title>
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
    <a href="index.php?page=espace&inscription_id=<?= $iid ?>"      class="sidebar-link"><i class="fas fa-th-large"></i> Tableau de bord</a>
    <a href="index.php?page=espace&inscription_id=<?= $iid ?>"      class="sidebar-link"><i class="fas fa-graduation-cap"></i> Mes cours</a>
    <a href="index.php?page=progression&inscription_id=<?= $iid ?>" class="sidebar-link"><i class="fas fa-chart-line"></i> Ma progression</a>
    <a href="index.php?page=certificats&inscription_id=<?= $iid ?>" class="sidebar-link active"><i class="fas fa-certificate"></i> Mes certificats</a>
    <div class="sidebar-section">Compte</div>
    <a href="index.php?page=profil&inscription_id=<?= $iid ?>"      class="sidebar-link"><i class="fas fa-user"></i> Mon profil</a>
    <a href="index.php?page=formations"                              class="sidebar-link"><i class="fas fa-search"></i> Explorer</a>
  </aside>

  <main class="main-content">
    <h1>Mes Certificats</h1>
    <p class="subtitle">Vos certificats de réussite pour chaque formation complétée.</p>

    <?php if (empty($formations)): ?>
    <div class="alert alert-error">
      <i class="fas fa-info-circle"></i>
      Aucun certificat disponible. Terminez une formation pour obtenir votre certificat.
      <a href="index.php?page=formations" style="color:#2D6DFF;font-weight:700;display:block;margin-top:8px;">Découvrir nos formations →</a>
    </div>
    <?php else: ?>
    <?php foreach ($formations as $f):
      $c = $niveau_colors[$f['niveau']] ?? ['bg'=>'#f1f5f9','text'=>'#475569'];
      $date_cert = date('d M Y', strtotime($f['date_paiement'] ?? $f['date_inscription']));
    ?>
    <div class="certificat-card">
      <div class="certificat-icon"><i class="fas fa-award"></i></div>
      <div class="certificat-body">
        <h3><?= htmlspecialchars($f['titre']) ?></h3>
        <p>
          <span style="background:<?= $c['bg'] ?>;color:<?= $c['text'] ?>;padding:3px 12px;border-radius:20px;font-size:12px;font-weight:700;">
            <?= htmlspecialchars($f['niveau']) ?>
          </span>
          &nbsp;·&nbsp; Obtenu le <?= $date_cert ?>
          &nbsp;·&nbsp; <?= htmlspecialchars($f['duree']) ?>
        </p>
      </div>
      <div class="certificat-actions">
        <a href="#" class="btn-dl" onclick="alert('Téléchargement du certificat de <?= htmlspecialchars($f['titre']) ?> — fonctionnalité à connecter.')">
          <i class="fas fa-download"></i> Télécharger
        </a>
      </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>

  </main>
</div>

</body>
</html>
