<?php
// views/home.php — Page d'accueil
$pageTitle   = 'Accueil';
$currentPage = 'home';
$base        = '';
require_once 'views/partials/header.php';
?>

<!-- ====== HERO ====== -->
<section class="hero">
  <div class="hero-content">
    <h1>learn , <span class="highlight-build">build</span> ,<br>scale</h1>
    <p class="tagline">Le savoir est un pouvoir qui attend d'être <span class="highlight">activé</span>.</p>
    <a href="index.php?page=formations" class="btn btn-main">
      Activez votre potentiel
      <span class="arrow-btn"><i class="fas fa-arrow-right"></i></span>
    </a>
  </div>

  <div class="hero-right">
    <div class="hero-float float-prog">
      <div class="f-icon f-icon-blue"><i class="fas fa-chart-bar"></i></div>
      <div class="f-val">+29%</div>
      <div class="f-label">Progression</div>
    </div>
    <div class="hero-circle">
      <img src="https://images.unsplash.com/photo-1580894894513-541e068a3e2b?w=700&auto=format&fit=crop&q=80"
           alt="Apprenante avec ordinateur">
    </div>
    <div class="hero-float float-learn">
      <div class="f-icon f-icon-green"><i class="fas fa-users"></i></div>
      <div class="f-val">1,253</div>
      <div class="f-label">Apprenants</div>
    </div>
    <div class="hero-float float-cert">
      <div class="f-icon f-icon-purple"><i class="fas fa-certificate"></i></div>
      <div class="f-val">2,456</div>
      <div class="f-label">Certificats</div>
    </div>
    <div class="rating-badge"><span class="star">★</span> 4.8 Avis learners</div>
  </div>
</section>

<!-- ====== AVANTAGES ====== -->
<section class="benefits">
  <h2>Rejoignez-nous et découvrez les formations qui vont <span class="highlight">booster votre carrière</span></h2>
  <div class="benefits-grid">
    <div class="benefit-card">
      <div class="b-icon-wrap"><i class="fas fa-clock"></i></div>
      <h3>Temps flexibles</h3>
      <p>Apprenez quand vous voulez, où que vous soyez.</p>
    </div>
    <div class="benefit-card">
      <div class="b-icon-wrap"><i class="fas fa-rocket"></i></div>
      <h3>À votre rythme</h3>
      <p>Des parcours adaptés à votre niveau et vos objectifs.</p>
    </div>
    <div class="benefit-card">
      <div class="b-icon-wrap"><i class="fas fa-laptop"></i></div>
      <h3>Présentiel ou en ligne</h3>
      <p>Des formations disponibles sous les deux formats.</p>
    </div>
  </div>
</section>

<!-- ====== CATÉGORIES ====== -->
<section class="categories">
  <div class="categories-grid">
    <div class="cat cat-data" onclick="location.href='index.php?page=formations&niveau=Débutant'">
      <i class="fas fa-database"></i><span>Data</span>
    </div>
    <div class="cat cat-cyber" onclick="location.href='index.php?page=formations&niveau=Avancé'">
      <i class="fas fa-shield-alt"></i><span>Cybersécurité</span>
    </div>
    <div class="cat cat-ia" onclick="location.href='index.php?page=formations&niveau=Intermédiaire'">
      <i class="fas fa-brain"></i><span>IA</span>
    </div>
    <div class="cat cat-dev" onclick="location.href='index.php?page=formations'">
      <i class="fas fa-code"></i><span>Dev Web</span>
    </div>
    <div class="cat cat-devops" onclick="location.href='index.php?page=formations'">
      <i class="fas fa-cogs"></i><span>DevOps</span>
    </div>
  </div>
</section>

<!-- ====== FORMATIONS PHARES ====== -->
<section class="formations">
  <h2>Nos Formations Phares</h2>
  <div class="formations-grid">
    <?php
    $phares = [
      ['titre'=>'Intelligence Artificielle',        'icon'=>'fa-brain',      'class'=>'icon-ia',    'level'=>'level-ia',    'label'=>'Débutant à Avancé', 'desc'=>'Maîtrisez le machine learning, les réseaux de neurones et le NLP.', 'id'=>1],
      ['titre'=>'Data Science avec Python',          'icon'=>'fa-database',   'class'=>'icon-data',  'level'=>'level-data',  'label'=>'Débutant à Avancé', 'desc'=>'Analysez, visualisez et exploitez vos données avec Python.', 'id'=>2],
      ['titre'=>'Développement Web Full Stack',      'icon'=>'fa-code',       'class'=>'icon-web',   'level'=>'level-web',   'label'=>'Débutant à Avancé', 'desc'=>'Du HTML/CSS au back-end PHP/MySQL, devenez développeur complet.', 'id'=>3],
      ['titre'=>'Cybersécurité & Ethical Hacking',  'icon'=>'fa-shield-alt', 'class'=>'icon-cyber', 'level'=>'level-cyber', 'label'=>'Débutant à Avancé', 'desc'=>'Protégez les systèmes, identifiez les vulnérabilités.', 'id'=>4],
    ];
    $imgs = [
      'https://images.unsplash.com/photo-1677442136019-21780ecad995?w=600&auto=format&fit=crop&q=80',
      'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600&auto=format&fit=crop&q=80',
      'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=600&auto=format&fit=crop&q=80',
      'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=600&auto=format&fit=crop&q=80',
    ];
    foreach ($phares as $i => $f): ?>
    <div class="formation-card">
      <div class="cat-icon <?= $f['class'] ?>"><i class="fas <?= $f['icon'] ?>"></i></div>
      <img src="<?= $imgs[$i] ?>" alt="<?= $f['titre'] ?>">
      <div class="card-body">
        <h3><?= $f['titre'] ?></h3>
        <span class="level <?= $f['level'] ?>"><?= $f['label'] ?></span>
        <p><?= $f['desc'] ?></p>
      </div>
      <div class="card-footer">
        <a href="index.php?page=formation-detail&id=<?= $f['id'] ?>" class="btn-small">
          En savoir plus <span class="arr"><i class="fas fa-arrow-right"></i></span>
        </a>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ====== STATS ====== -->
<section class="global-stats">
  <div class="stat-item">
    <div class="stat-bubble bubble-blue"><i class="fas fa-trophy"></i></div>
    <div class="stat-text"><h3>12.456+</h3><p>Apprenants formés</p></div>
  </div>
  <div class="stat-item">
    <div class="stat-bubble bubble-green"><i class="fas fa-chart-line"></i></div>
    <div class="stat-text"><h3>94.7%</h3><p>Taux de réussite</p></div>
  </div>
  <div class="stat-item">
    <div class="stat-bubble bubble-purple"><i class="fas fa-medal"></i></div>
    <div class="stat-text"><h3>2.456+</h3><p>Certificats délivrés</p></div>
  </div>
</section>

<!-- ====== TÉMOIGNAGES ====== -->
<section class="testimonials">
  <h2>Ce que nos <span class="highlight-purple">étudiants</span> disent</h2>
  <div class="testimonial-grid">
    <div class="testimonial">
      <div class="t-header">
        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=120&auto=format&fit=crop&q=80" alt="Yassine B.">
        <div><div class="tname">Yassine B.</div><div class="trole">Étudiant en Data Science</div></div>
        <span class="q-icon q-blue">&#8221;&#8221;</span>
      </div>
      <div class="stars">★★★★★</div>
      <p>Les formations sont de grande qualité et très complètes. J'ai pu développer de nouvelles compétences et décrocher un stage.</p>
    </div>
    <div class="testimonial">
      <div class="t-header">
        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=120&auto=format&fit=crop&q=80" alt="Sara K.">
        <div><div class="tname">Sara K.</div><div class="trole">Développeuse Web</div></div>
        <span class="q-icon q-purple">&#8221;&#8221;</span>
      </div>
      <div class="stars">★★★★★</div>
      <p>La formation Full Stack m'a permis de passer de zéro à développeuse professionnelle. Les projets pratiques sont incroyables !</p>
    </div>
    <div class="testimonial">
      <div class="t-header">
        <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=120&auto=format&fit=crop&q=80" alt="Mehdi A.">
        <div><div class="tname">Mehdi A.</div><div class="trole">Spécialiste Cybersécurité</div></div>
        <span class="q-icon q-green">&#8221;&#8221;</span>
      </div>
      <div class="stars">★★★★★</div>
      <p>Le contenu en cybersécurité est à jour et très pratique. Aujourd'hui je travaille dans une entreprise de renom.</p>
    </div>
  </div>
  <div class="t-dots">
    <div class="t-dot active"></div>
    <div class="t-dot"></div>
    <div class="t-dot"></div>
  </div>
</section>

<!-- ====== CTA ====== -->
<section class="final-cta">
  <div class="cta-inner">
    <div>
      <h2>Prêt à booster votre carrière ?</h2>
      <p>Rejoignez des milliers d'apprenants et commencez dès aujourd'hui.</p>
      <a href="index.php?page=formations" class="btn btn-main">
        S'inscrire gratuitement
        <span class="arrow-btn"><i class="fas fa-arrow-right"></i></span>
      </a>
    </div>
    <div class="cta-plane">
      <img src="images/logo.png" alt="Logo" style="height:160px;">
    </div>
  </div>
</section>

<?php require_once 'views/partials/footer.php'; ?>
