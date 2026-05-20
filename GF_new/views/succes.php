<?php
// views/succes.php — Confirmation après paiement
// Variables : $inscription (array), $iid (int)

$nom_complet = htmlspecialchars(trim($inscription['prenom'] . ' ' . $inscription['nom']));
$titre       = htmlspecialchars($inscription['titre']);
$date_debut  = date('d M Y', strtotime('+14 days'));
$iid         = $inscription['id'];
$base        = '';
require_once 'views/partials/header.php';
?>

<div class="confirmation-wrap">
  <div class="confirmation-icon"><i class="fas fa-check"></i></div>
  <h1>Inscription confirmée !</h1>
  <p>
    Félicitations <strong><?= $nom_complet ?></strong> !<br>
    Vous êtes inscrit(e) à <strong><?= $titre ?></strong>.<br>
    La formation commence le <strong><?= $date_debut ?></strong>.<br><br>
    Un email de confirmation vous sera envoyé prochainement.
  </p>
  <div class="confirmation-actions">
    <a href="index.php?page=espace&inscription_id=<?= $iid ?>" class="btn btn-main">
      <i class="fas fa-graduation-cap"></i>&nbsp; Accéder à mon espace
    </a>
    <a href="index.php?page=formations" class="btn-outline">
      Voir d'autres formations
    </a>
  </div>
</div>

<?php require_once 'views/partials/footer.php'; ?>
