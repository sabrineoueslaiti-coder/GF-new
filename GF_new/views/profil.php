<?php
// views/profil.php — Mon Profil
// Variables : $user (array), $errors (array), $success (string), $iid (int)

$initiales   = strtoupper(substr($user['prenom'],0,1) . substr($user['nom'],0,1));
$nom_complet = htmlspecialchars($user['prenom'] . ' ' . $user['nom']);
$iid         = $user['id'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mon Profil | Learn · Build · Scale</title>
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
    <a href="index.php?page=certificats&inscription_id=<?= $iid ?>" class="sidebar-link"><i class="fas fa-certificate"></i> Mes certificats</a>
    <div class="sidebar-section">Compte</div>
    <a href="index.php?page=profil&inscription_id=<?= $iid ?>"      class="sidebar-link active"><i class="fas fa-user"></i> Mon profil</a>
    <a href="index.php?page=formations"                              class="sidebar-link"><i class="fas fa-search"></i> Explorer</a>
  </aside>

  <main class="main-content">
    <h1>Mon Profil</h1>
    <p class="subtitle">Gérez vos informations personnelles et votre mot de passe.</p>

    <!-- Avatar & nom -->
    <div class="profil-header">
      <div class="profil-avatar"><?= $initiales ?></div>
      <div class="profil-info">
        <h2><?= $nom_complet ?></h2>
        <p><?= htmlspecialchars($user['email']) ?></p>
        <p style="font-size:13px;color:#94a3b8;margin-top:4px;">
          Membre depuis le <?= date('d M Y', strtotime($user['date_inscription'])) ?>
        </p>
      </div>
    </div>

    <!-- Alertes -->
    <?php if (!empty($errors)): ?>
    <div class="alert alert-error">
      <i class="fas fa-exclamation-triangle"></i>
      <div><?php foreach ($errors as $e): ?><p><?= htmlspecialchars($e) ?></p><?php endforeach; ?></div>
    </div>
    <?php endif; ?>

    <?php if ($success): ?>
    <div class="alert alert-success">
      <i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?>
    </div>
    <?php endif; ?>

    <!-- Formulaire profil -->
    <div class="form-card">
      <form method="POST" action="index.php?page=profil&inscription_id=<?= $iid ?>">

        <p class="form-section-title"><i class="fas fa-user"></i> Informations personnelles</p>
        <div class="form-grid-2">
          <div class="form-group">
            <label>Prénom</label>
            <input type="text" name="prenom" value="<?= htmlspecialchars($user['prenom']) ?>" required>
          </div>
          <div class="form-group">
            <label>Nom</label>
            <input type="text" name="nom" value="<?= htmlspecialchars($user['nom']) ?>" required>
          </div>
          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
          </div>
          <div class="form-group">
            <label>Téléphone</label>
            <input type="tel" name="telephone" value="<?= htmlspecialchars($user['telephone'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label>Pays</label>
            <input type="text" name="pays" value="<?= htmlspecialchars($user['pays'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label>Ville</label>
            <input type="text" name="ville" value="<?= htmlspecialchars($user['ville'] ?? '') ?>">
          </div>
        </div>

        <p class="form-section-title" style="margin-top:8px;"><i class="fas fa-lock"></i> Changer le mot de passe <span style="font-weight:400;font-size:13px;color:#94a3b8;">(optionnel)</span></p>
        <div class="form-grid-2">
          <div class="form-group">
            <label>Mot de passe actuel</label>
            <input type="password" name="mdp_actuel" placeholder="Votre mot de passe actuel">
          </div>
          <div></div>
          <div class="form-group">
            <label>Nouveau mot de passe</label>
            <input type="password" name="mdp_nouveau" placeholder="Min. 6 caractères">
          </div>
          <div class="form-group">
            <label>Confirmer le nouveau mot de passe</label>
            <input type="password" name="mdp_confirmer" placeholder="Répétez le nouveau mot de passe">
          </div>
        </div>

        <button type="submit" class="form-submit">
          <i class="fas fa-save" style="margin-right:8px;"></i> Enregistrer les modifications
        </button>

      </form>
    </div>
  </main>
</div>

</body>
</html>
