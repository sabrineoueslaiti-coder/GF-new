<?php
// views/paiement.php — Page de paiement / confirmation
// Variables : $inscription (array), $paid (bool)

$titre    = htmlspecialchars($inscription['titre']);
$prix     = number_format($inscription['prix'], 2, ',', ' ');
$nom_full = htmlspecialchars(trim($inscription['prenom'] . ' ' . $inscription['nom']));
$duree    = htmlspecialchars($inscription['duree']  ?? '12 semaines');
$rythme   = htmlspecialchars($inscription['rythme'] ?? '4h / semaine');
$mode_f   = htmlspecialchars($inscription['mode']   ?? 'Présentiel ou en ligne');
$date_debut = date('d M Y', strtotime('+14 days'));

$iid = (int)$_GET['id'];
?>

<?php if ($paid): ?>
<!-- ====== CONFIRMATION ====== -->
<div class="confirmation-wrap">
  <div class="confirmation-icon"><i class="fas fa-check"></i></div>
  <h1>Paiement confirmé !</h1>
  <p>
    Félicitations <strong><?= $nom_full ?></strong> !<br>
    Votre inscription à <strong><?= $titre ?></strong> est validée.<br>
    La formation commence le <strong><?= $date_debut ?></strong>.
  </p>
  <div class="confirmation-actions">
    <a href="index.php?page=espace&inscription_id=<?= $iid ?>" class="btn btn-main">
      <i class="fas fa-graduation-cap"></i> Accéder à mon espace
    </a>
    <a href="index.php?page=formations" class="btn-outline">Voir d'autres formations</a>
  </div>
</div>

<?php else: ?>
<!-- ====== FORMULAIRE PAIEMENT ====== -->
<div class="paiement-page">
  <div class="paiement-container">

    <a href="index.php?page=formations" class="inscription-back" style="display:inline-flex;align-items:center;gap:8px;color:#64748b;font-weight:600;font-size:14px;margin-bottom:28px;">
      <i class="fas fa-arrow-left"></i> Retour
    </a>

    <div class="inscription-header">
      <h1>Finaliser votre inscription</h1>
      <p>Choisissez votre méthode de paiement pour confirmer votre place.</p>
    </div>

    <div class="paiement-grid">

      <!-- Formulaire -->
      <div class="paiement-form-card">
        <form method="POST" action="index.php?page=paiement&id=<?= $iid ?>">

          <p class="form-section-title"><i class="fas fa-credit-card"></i> Méthode de paiement</p>

          <div class="methode-grid">
            <div class="methode-option">
              <input type="radio" name="methode" id="carte" value="carte" checked>
              <label for="carte"><i class="fas fa-credit-card"></i>Carte bancaire</label>
            </div>
            <div class="methode-option">
              <input type="radio" name="methode" id="virement" value="virement">
              <label for="virement"><i class="fas fa-university"></i>Virement</label>
            </div>
            <div class="methode-option">
              <input type="radio" name="methode" id="especes" value="especes">
              <label for="especes"><i class="fas fa-money-bill-wave"></i>Espèces</label>
            </div>
          </div>

          <div class="card-fields" id="carte-fields">
            <div class="form-group" style="margin-bottom:0;">
              <label>Numéro de carte</label>
              <input type="text" placeholder="1234 5678 9012 3456" maxlength="19">
            </div>
            <div class="card-fields-row">
              <div class="form-group" style="margin-bottom:0;">
                <label>Expiration</label>
                <input type="text" placeholder="MM / AA" maxlength="7">
              </div>
              <div class="form-group" style="margin-bottom:0;">
                <label>CVV</label>
                <input type="text" placeholder="123" maxlength="4">
              </div>
            </div>
          </div>

          <button type="submit" class="form-submit">
            Confirmer le paiement — <?= $prix ?> TND
          </button>

        </form>
      </div>

      <!-- Récapitulatif -->
      <div class="paiement-recap-card">
        <h3>Récapitulatif</h3>
        <div class="recap-line"><span><?= $titre ?></span></div>
        <div class="recap-line"><span>Durée</span><strong><?= $duree ?></strong></div>
        <div class="recap-line"><span>Rythme</span><strong><?= $rythme ?></strong></div>
        <div class="recap-line"><span>Mode</span><strong><?= $mode_f ?></strong></div>
        <div class="recap-line"><span>Apprenant</span><strong><?= $nom_full ?></strong></div>
        <div class="recap-line"><span>Date de début</span><strong><?= $date_debut ?></strong></div>
        <div class="recap-line" style="margin-top:12px;">
          <span class="recap-total">Total</span>
          <span class="recap-total"><?= $prix ?> TND</span>
        </div>
        <div style="margin-top:20px;padding:14px;background:#f0fdf4;border-radius:10px;font-size:13px;color:#16a34a;display:flex;gap:10px;align-items:flex-start;">
          <i class="fas fa-shield-alt" style="margin-top:2px;flex-shrink:0;"></i>
          <span>Paiement sécurisé. Certificat inclus après validation du parcours.</span>
        </div>
      </div>

    </div>
  </div>
</div>

<script>
// Afficher/masquer les champs carte
document.querySelectorAll('input[name="methode"]').forEach(r => {
  r.addEventListener('change', () => {
    document.getElementById('carte-fields').style.display =
      r.value === 'carte' ? 'block' : 'none';
  });
});
</script>
<?php endif; ?>
