<?php
// views/cours.php — Accès aux cours (protégé — inscription payée requise)
// Variables : $user (array), $formations (array), $iid (int)

$initiales   = strtoupper(substr($user['prenom'],0,1) . substr($user['nom'],0,1));
$iid         = $user['id'];

$hero_imgs = [
    'https://images.unsplash.com/photo-1677442135703-1787eea5ce01?w=800&h=400&fit=crop',
    'https://images.unsplash.com/photo-1620712943543-bcc4688e7485?w=800&h=400&fit=crop',
    'https://images.unsplash.com/photo-1509228627152-72ae9ae6848d?w=800&h=400&fit=crop',
    'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800&h=400&fit=crop',
];

$modules_exemple = [
    ['titre'=>'Introduction & Objectifs',     'duree'=>'45 min',  'done'=>true],
    ['titre'=>'Fondamentaux théoriques',       'duree'=>'1h 30',   'done'=>true],
    ['titre'=>'Atelier pratique guidé',        'duree'=>'2h 00',   'done'=>false],
    ['titre'=>'Études de cas réels',           'duree'=>'1h 15',   'done'=>false],
    ['titre'=>'Projet final & Évaluation',     'duree'=>'3h 00',   'done'=>false],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mes Cours | Learn · Build · Scale</title>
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
    <a href="index.php?page=cours&inscription_id=<?= $iid ?>"       class="sidebar-link active"><i class="fas fa-graduation-cap"></i> Mes cours</a>
    <a href="index.php?page=progression&inscription_id=<?= $iid ?>" class="sidebar-link"><i class="fas fa-chart-line"></i> Ma progression</a>
    <a href="index.php?page=certificats&inscription_id=<?= $iid ?>" class="sidebar-link"><i class="fas fa-certificate"></i> Mes certificats</a>
    <div class="sidebar-section">Compte</div>
    <a href="index.php?page=profil&inscription_id=<?= $iid ?>"      class="sidebar-link"><i class="fas fa-user"></i> Mon profil</a>
    <a href="index.php?page=formations"                              class="sidebar-link"><i class="fas fa-search"></i> Explorer</a>
  </aside>

  <main class="main-content">
    <h1>Mes Cours</h1>
    <p class="subtitle">Accédez à vos formations payées et continuez votre apprentissage.</p>

    <?php if (empty($formations)): ?>
    <div class="alert alert-error">
      <i class="fas fa-lock"></i>
      Aucun cours accessible. Inscrivez-vous à une formation pour y accéder.
      <a href="index.php?page=formations" style="color:#2D6DFF;font-weight:700;display:block;margin-top:8px;">Voir les formations →</a>
    </div>
    <?php else: ?>
    <?php foreach ($formations as $idx => $f):
      $img = $hero_imgs[$idx % count($hero_imgs)];
    ?>
    <div style="background:#fff;border-radius:18px;box-shadow:0 4px 24px rgba(45,109,255,0.08);margin-bottom:32px;overflow:hidden;">
      <!-- Bandeau formation -->
      <div style="position:relative;">
        <img src="<?= $img ?>" alt="<?= htmlspecialchars($f['titre']) ?>" style="width:100%;height:200px;object-fit:cover;">
        <div style="position:absolute;inset:0;background:linear-gradient(to right,rgba(15,23,42,0.7),transparent);display:flex;align-items:flex-end;padding:24px 28px;">
          <div>
            <h3 style="color:#fff;font-size:22px;font-weight:900;margin-bottom:4px;"><?= htmlspecialchars($f['titre']) ?></h3>
            <span style="color:rgba(255,255,255,.7);font-size:13px;"><?= htmlspecialchars($f['duree']) ?> · <?= htmlspecialchars($f['niveau']) ?></span>
          </div>
        </div>
      </div>
      <!-- Liste modules -->
      <div style="padding:28px;">
        <h4 style="font-size:16px;font-weight:800;margin-bottom:16px;color:#0F172A;">Contenu du cours</h4>
        <div class="prog-chapters">
          <?php foreach ($modules_exemple as $mi => $m): ?>
          <div class="prog-chapter <?= $m['done'] ? 'done' : '' ?>" style="justify-content:space-between;">
            <div style="display:flex;align-items:center;gap:14px;">
              <span class="chap-num"><?= $mi+1 ?>.</span>
              <i class="fas <?= $m['done'] ? 'fa-check-circle' : 'fa-play-circle' ?>"></i>
              <span><?= htmlspecialchars($m['titre']) ?></span>
            </div>
            <div style="display:flex;align-items:center;gap:14px;flex-shrink:0;">
              <span style="font-size:12px;color:#94a3b8;"><?= $m['duree'] ?></span>
              <?php if ($m['done']): ?>
              <span style="font-size:12px;color:#16C47F;font-weight:700;">Terminé</span>
              <?php else: ?>
              <a href="#" style="font-size:12px;color:#2D6DFF;font-weight:700;">Démarrer</a>
              <?php endif; ?>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>

  </main>
</div>

</body>
</html>
