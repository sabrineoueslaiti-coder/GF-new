<?php
// views/inscription.php — Formulaire d'inscription
// Variables : $formation (array), $errors (array)
?>

<div class="inscription-page">
  <div class="inscription-container">

    <a href="index.php?page=formation-detail&id=<?= $formation['id'] ?>" class="inscription-back">
      <i class="fas fa-arrow-left"></i> Retour à la formation
    </a>

    <div class="inscription-header">
      <h1>Créer votre compte</h1>
      <p>Remplissez le formulaire pour vous inscrire à la formation.</p>
    </div>

    <!-- Récap formation -->
    <div class="formation-recap">
      <i class="fas fa-graduation-cap"></i>
      <div>
        <div class="recap-titre"><?= htmlspecialchars($formation['titre']) ?></div>
        <div style="font-size:13px;color:#64748b;"><?= htmlspecialchars($formation['duree']) ?> · <?= htmlspecialchars($formation['mode']) ?></div>
      </div>
      <div class="recap-prix"><?= number_format($formation['prix'],0,',',' ') ?> TND</div>
    </div>

    <!-- Erreurs -->
    <?php if (!empty($errors)): ?>
    <div class="alert alert-error">
      <i class="fas fa-exclamation-triangle"></i>
      <div><?php foreach ($errors as $e): ?><p><?= htmlspecialchars($e) ?></p><?php endforeach; ?></div>
    </div>
    <?php endif; ?>

    <!-- Formulaire -->
    <div class="form-card">
      <form method="POST" action="index.php?page=inscription&formation_id=<?= $formation['id'] ?>">

        <p class="form-section-title"><i class="fas fa-user"></i> Informations personnelles</p>
        <div class="form-grid-2">
          <div class="form-group">
            <label for="prenom">Prénom *</label>
            <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>" placeholder="Votre prénom" required>
          </div>
          <div class="form-group">
            <label for="nom">Nom *</label>
            <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>" placeholder="Votre nom" required>
          </div>
          <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" placeholder="exemple@email.com" required>
          </div>
          <div class="form-group">
            <label for="telephone">Téléphone</label>
            <input type="tel" id="telephone" name="telephone" value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>" placeholder="+216 XX XXX XXX">
          </div>
          <div class="form-group">
            <label for="pays">Pays</label>
            <input type="text" id="pays" name="pays" value="<?= htmlspecialchars($_POST['pays'] ?? '') ?>" placeholder="Tunisie">
          </div>
          <div class="form-group">
            <label for="ville">Ville</label>
            <input type="text" id="ville" name="ville" value="<?= htmlspecialchars($_POST['ville'] ?? '') ?>" placeholder="Tunis">
          </div>
        </div>

        <p class="form-section-title" style="margin-top:8px;"><i class="fas fa-lock"></i> Sécurité</p>
        <div class="form-grid-2">
          <div class="form-group">
            <label for="mot_de_passe">Mot de passe *</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" placeholder="Min. 6 caractères" required>
          </div>
          <div class="form-group">
            <label for="confirmer_mdp">Confirmer le mot de passe *</label>
            <input type="password" id="confirmer_mdp" name="confirmer_mdp" placeholder="Répétez le mot de passe" required>
          </div>
        </div>

        <button type="submit" class="form-submit">
          Continuer vers le paiement <i class="fas fa-arrow-right" style="margin-left:8px;"></i>
        </button>

      </form>
    </div>

  </div>
</div>
