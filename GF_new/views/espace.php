<?php
// views/espace.php — Espace apprenant (mes cours)
// Variables : $user (array), $mes_formations (array)

$initiales   = strtoupper(substr($user['prenom'],0,1) . substr($user['nom'],0,1));
$nom_complet = htmlspecialchars($user['prenom'] . ' ' . $user['nom']);
$iid         = $user['id'];

$hero_imgs = [
    'https://images.unsplash.com/photo-1677442135703-1787eea5ce01?w=400&h=220&fit=crop',
    'https://images.unsplash.com/photo-1620712943543-bcc4688e7485?w=400&h=220&fit=crop',
    'https://images.unsplash.com/photo-1509228627152-72ae9ae6848d?w=400&h=220&fit=crop',
    'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=400&h=220&fit=crop',
];
$progressions = [40, 15, 0, 75, 100];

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
  <title>Mon Espace | Learn · Build · Scale</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- TOPBAR -->
<div class="dashboard-topbar">
  <a href="index.php" class="topbar-logo">
    <span class="logo-dot"></span> Learn · Build · Scale
  </a>
  <nav class="topbar-nav">
    <a href="index.php?page=formations">Formations</a>
    <a href="index.php?page=espace&inscription_id=<?= $iid ?>" style="color:#2D6DFF;">Mon espace</a>
  </nav>
  <div style="display:flex;align-items:center;gap:12px;">
    <div class="dashboard-topbar" style="all:unset;display:flex;align-items:center;gap:10px;">
      <div class="profil-avatar" style="width:36px;height:36px;font-size:14px;"><?= $initiales ?></div>
      <span style="font-size:14px;font-weight:600;"><?= $nom_complet ?></span>
    </div>
  </div>
</div>

<!-- LAYOUT -->
<div class="dashboard-layout">

  <!-- SIDEBAR -->
  <aside class="sidebar">
    <div class="sidebar-section">Navigation</div>
    <a href="index.php?page=espace&inscription_id=<?= $iid ?>" class="sidebar-link active">
      <i class="fas fa-th-large"></i> Tableau de bord
    </a>
    <a href="index.php?page=espace&inscription_id=<?= $iid ?>" class="sidebar-link">
      <i class="fas fa-graduation-cap"></i> Mes cours
      <?php if (!empty($mes_formations)): ?>
      <span class="sidebar-badge"><?= count($mes_formations) ?></span>
      <?php endif; ?>
    </a>
    <a href="index.php?page=progression&inscription_id=<?= $iid ?>" class="sidebar-link">
      <i class="fas fa-chart-line"></i> Ma progression
    </a>
    <a href="index.php?page=certificats&inscription_id=<?= $iid ?>" class="sidebar-link">
      <i class="fas fa-certificate"></i> Mes certificats
    </a>
    <div class="sidebar-section">Compte</div>
    <a href="index.php?page=profil&inscription_id=<?= $iid ?>" class="sidebar-link">
      <i class="fas fa-user"></i> Mon profil
    </a>
    <a href="index.php?page=formations" class="sidebar-link">
      <i class="fas fa-search"></i> Explorer les formations
    </a>
  </aside>

  <!-- CONTENU PRINCIPAL -->
  <main class="main-content">
    <h1>Bonjour, <?= htmlspecialchars($user['prenom']) ?> 👋</h1>
    <p class="subtitle">Bienvenue dans votre espace d'apprentissage.</p>

    <!-- Cartes stats -->
    <div class="dashboard-cards">
      <div class="dash-card">
        <div class="dash-card-icon blue"><i class="fas fa-graduation-cap"></i></div>
        <div>
          <h3><?= count($mes_formations) ?></h3>
          <p>Formation<?= count($mes_formations) > 1 ? 's' : '' ?> en cours</p>
        </div>
      </div>
      <div class="dash-card">
        <div class="dash-card-icon purple"><i class="fas fa-chart-line"></i></div>
        <div>
          <h3>--</h3>
          <p>Modules complétés</p>
        </div>
      </div>
      <div class="dash-card">
        <div class="dash-card-icon green"><i class="fas fa-certificate"></i></div>
        <div>
          <h3>0</h3>
          <p>Certificats obtenus</p>
        </div>
      </div>
    </div>

    <!-- Formations -->
    <h2 style="font-size:20px;font-weight:800;margin-bottom:20px;">Mes Formations</h2>

    <?php if (empty($mes_formations)): ?>
    <div class="alert alert-error">
      <i class="fas fa-info-circle"></i>
      Vous n'avez pas encore de formations actives. <a href="index.php?page=formations" style="color:#2D6DFF;font-weight:700;">Explorer les formations →</a>
    </div>
    <?php else: ?>
    <?php foreach ($mes_formations as $idx => $f):
      $img  = $hero_imgs[$idx % count($hero_imgs)];
      $prog = $progressions[$idx % count($progressions)];
      $c    = $niveau_colors[$f['niveau']] ?? ['bg'=>'#f1f5f9','text'=>'#475569'];
    ?>
    <div class="formation-cours-card">
      <div class="formation-cours-img">
        <img src="<?= $img ?>" alt="<?= htmlspecialchars($f['titre']) ?>">
        <span class="cours-badge" style="background:<?= $c['bg'] ?>;color:<?= $c['text'] ?>">
          <?= htmlspecialchars($f['niveau']) ?>
        </span>
      </div>
      <div class="formation-cours-body">
        <h3><?= htmlspecialchars($f['titre']) ?></h3>
        <p><?= htmlspecialchars(mb_substr($f['description'],0,120)) ?>...</p>
        <div class="progress-bar-wrap">
          <div class="progress-bar-fill" style="width:<?= $prog ?>%;"></div>
        </div>
        <p class="progress-text"><?= $prog ?>% complété</p>
        <div class="cours-actions">
          <a href="index.php?page=progression&inscription_id=<?= $iid ?>" class="btn-continuer">
            <?= $prog > 0 ? 'Continuer' : 'Commencer' ?>
          </a>
          <a href="index.php?page=formation-detail&id=<?= $f['formation_id'] ?>" class="btn-details">
            Détails
          </a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
  </main>

</div>
</body>
</html>
