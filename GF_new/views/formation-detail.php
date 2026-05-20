<?php
// views/formation-detail.php — Détail d'une formation
// Variable disponible : $formation (array)

$titre       = htmlspecialchars($formation['titre']);
$description = htmlspecialchars($formation['description']);
$niveau      = htmlspecialchars($formation['niveau']  ?? 'Tous niveaux');
$duree       = htmlspecialchars($formation['duree']   ?? '12 semaines');
$rythme      = htmlspecialchars($formation['rythme']  ?? '4h / semaine');
$mode        = htmlspecialchars($formation['mode']    ?? 'Présentiel ou en ligne');
$prix        = number_format($formation['prix'], 0, ',', ' ');

// Compétences & apprentissages (JSON ou fallback)
$competences  = json_decode($formation['competences']   ?? '', true) ?: ['Gestion de projet','Développement logiciel','Communication','Travail en équipe'];
$apprentissages = json_decode($formation['apprentissages'] ?? '', true) ?: [
    'Acquérir une compréhension approfondie des pratiques clés du domaine.',
    'Maîtriser les méthodes et outils modernes utilisés en entreprise.',
    'Créer des livrables professionnels tout au long du parcours.',
    'Développer communication stratégique et gestion des parties prenantes.',
];

$temoignages = [
    ['texte'=>'Rejoindre cette formation a été une vraie révélation. Cela m\'a offert des perspectives que je n\'aurais jamais découvertes seul.',    'nom'=>'Hichem',     'avatar'=>'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=80&h=80&fit=crop'],
    ['texte'=>'Grâce aux conseils de mon formateur et au contenu de qualité, j\'ai réussi à atteindre mes objectifs professionnels.',                 'nom'=>'Ali Bouadel', 'avatar'=>'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?w=80&h=80&fit=crop'],
    ['texte'=>'Une expérience incroyable ! Les projets pratiques m\'ont permis de construire un portfolio solide et de décrocher mon premier emploi.','nom'=>'Leila M.',    'avatar'=>'https://images.unsplash.com/photo-1531746020798-e6953c6e8e04?w=80&h=80&fit=crop'],
];

$hero_imgs = [
    'https://images.unsplash.com/photo-1677442136019-21780ecad995?w=800&h=450&fit=crop',
    'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800&h=450&fit=crop',
    'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=800&h=450&fit=crop',
    'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=800&h=450&fit=crop',
];
$heroImg = $hero_imgs[$formation['id'] % count($hero_imgs)];
?>

<!-- ====== HERO DÉTAIL ====== -->
<section class="detail-hero">
  <div class="detail-hero-container">

    <!-- Gauche -->
    <div>
      <p class="detail-hero-breadcrumb">
        <a href="index.php?page=formations">Formations</a> &rsaquo; <?= $titre ?>
      </p>
      <h1><?= $titre ?></h1>
      <p class="detail-hero-desc"><?= $description ?></p>
      <div class="detail-tags">
        <span class="detail-tag"><i class="fas fa-signal"></i> <?= $niveau ?></span>
        <span class="detail-tag"><i class="fas fa-clock"></i> <?= $duree ?></span>
        <span class="detail-tag"><i class="fas fa-sync-alt"></i> <?= $rythme ?></span>
        <span class="detail-tag"><i class="fas fa-laptop-house"></i> <?= $mode ?></span>
      </div>
    </div>

    <!-- Carte droite -->
    <div class="detail-card">
      <img class="detail-card-img" src="<?= $heroImg ?>" alt="<?= $titre ?>">
      <div class="detail-card-price"><?= $prix ?> TND</div>
      <a href="index.php?page=inscription&formation_id=<?= $formation['id'] ?>" class="btn btn-main">
        S'inscrire maintenant
        <span class="arrow-btn"><i class="fas fa-arrow-right"></i></span>
      </a>
      <div class="detail-card-info">
        <div class="detail-card-info-item"><i class="fas fa-signal"></i><span><?= $niveau ?></span></div>
        <div class="detail-card-info-item"><i class="fas fa-clock"></i><span><?= $duree ?> de contenu</span></div>
        <div class="detail-card-info-item"><i class="fas fa-sync-alt"></i><span><?= $rythme ?></span></div>
        <div class="detail-card-info-item"><i class="fas fa-laptop-house"></i><span><?= $mode ?></span></div>
        <div class="detail-card-info-item"><i class="fas fa-certificate"></i><span>Certificat inclus</span></div>
      </div>
    </div>

  </div>
</section>

<!-- ====== CORPS DÉTAIL ====== -->
<div class="detail-body">
  <div>

    <!-- Ce que vous apprendrez -->
    <div class="detail-section">
      <h2>Ce que vous apprendrez</h2>
      <div class="apprentissages-grid">
        <?php foreach ($apprentissages as $a): ?>
        <div class="apprentissage-item">
          <i class="fas fa-check-circle"></i>
          <span><?= htmlspecialchars($a) ?></span>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Compétences -->
    <div class="detail-section">
      <h2>Compétences développées</h2>
      <div class="competences-list">
        <?php foreach ($competences as $c): ?>
        <span class="competence-tag"><?= htmlspecialchars($c) ?></span>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Témoignages alumni -->
    <div class="detail-section">
      <h2>Ce que disent nos apprenants</h2>
      <?php foreach ($temoignages as $t): ?>
      <div class="temoignage-card">
        <p>"<?= htmlspecialchars($t['texte']) ?>"</p>
        <div class="temoignage-author">
          <img src="<?= $t['avatar'] ?>" alt="<?= $t['nom'] ?>">
          <span><?= htmlspecialchars($t['nom']) ?></span>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

  </div>

  <!-- Colonne droite vide (espace) -->
  <div></div>
</div>
