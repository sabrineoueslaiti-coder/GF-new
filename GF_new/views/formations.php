<?php
// views/formations.php — Liste des formations
// Variables disponibles : $formations (array), $niveau (string), $search (string)

$images = [
    'https://images.unsplash.com/photo-1677442136019-21780ecad995?w=600&h=340&fit=crop',
    'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600&h=340&fit=crop',
    'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=600&h=340&fit=crop',
    'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=600&h=340&fit=crop',
    'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600&h=340&fit=crop',
    'https://images.unsplash.com/photo-1555949963-aa79dcee981c?w=600&h=340&fit=crop',
];

$niveau_colors = [
    'Débutant'      => ['bg'=>'#E8F4FD','text'=>'#54A6FF'],
    'Intermédiaire' => ['bg'=>'#EDE8FD','text'=>'#7B61FF'],
    'Avancé'        => ['bg'=>'#E6F9F2','text'=>'#16C47F'],
];
?>

<div class="page-formations">

  <div class="page-formations-header">
    <h1>Nos Formations</h1>
    <p><?= count($formations) ?> formation<?= count($formations) > 1 ? 's' : '' ?> disponible<?= count($formations) > 1 ? 's' : '' ?></p>
  </div>

  <!-- FILTRES -->
  <div class="filter-bar">
    <a href="index.php?page=formations" class="filter-btn <?= empty($niveau) && empty($search) ? 'active' : '' ?>">Toutes</a>
    <a href="index.php?page=formations&niveau=Débutant"      class="filter-btn <?= $niveau==='Débutant'      ? 'active' : '' ?>">Débutant</a>
    <a href="index.php?page=formations&niveau=Intermédiaire" class="filter-btn <?= $niveau==='Intermédiaire' ? 'active' : '' ?>">Intermédiaire</a>
    <a href="index.php?page=formations&niveau=Avancé"        class="filter-btn <?= $niveau==='Avancé'        ? 'active' : '' ?>">Avancé</a>
  </div>

  <?php if (empty($formations)): ?>
    <div class="alert alert-error">
      <i class="fas fa-info-circle"></i>
      Aucune formation trouvée<?= !empty($search) ? ' pour "'.htmlspecialchars($search).'"' : '' ?>.
    </div>
  <?php else: ?>

  <div class="formations-list">
    <?php foreach ($formations as $idx => $f):
      $img  = $images[$idx % count($images)];
      $c    = $niveau_colors[$f['niveau']] ?? ['bg'=>'#f1f5f9','text'=>'#475569'];
    ?>
    <div class="f-card">
      <div class="f-card-img">
        <img src="<?= $img ?>" alt="<?= htmlspecialchars($f['titre']) ?>">
        <span class="f-card-badge" style="background:<?= $c['bg'] ?>;color:<?= $c['text'] ?>">
          <?= htmlspecialchars($f['niveau']) ?>
        </span>
      </div>
      <div class="f-card-body">
        <h3><?= htmlspecialchars($f['titre']) ?></h3>
        <p><?= htmlspecialchars($f['description']) ?></p>
        <div class="f-card-meta">
          <span><i class="fas fa-clock"></i> <?= htmlspecialchars($f['duree']) ?></span>
          <span><i class="fas fa-sync-alt"></i> <?= htmlspecialchars($f['rythme']) ?></span>
          <span><i class="fas fa-laptop-house"></i> <?= htmlspecialchars($f['mode']) ?></span>
        </div>
      </div>
      <div class="f-card-footer">
        <span class="f-card-price"><?= number_format($f['prix'], 0, ',', ' ') ?> TND</span>
        <a href="index.php?page=formation-detail&id=<?= $f['id'] ?>" class="btn-small">
          Voir la formation <span class="arr"><i class="fas fa-arrow-right"></i></span>
        </a>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <?php endif; ?>

</div>
