<?php
// views/partials/footer.php
// Pied de page commun à toutes les pages de la plateforme
if (!isset($base)) $base = '../';
?>

<footer>
  <div class="footer-container">

    <div class="footer-brand">
      <a href="<?= $base ?>index.php">
        <img src="<?= $base ?>images/logo.png" alt="Learn Build Scale" style="height:44px; margin-bottom:14px;">
      </a>
      <p>La plateforme de formation en ligne qui vous aide à apprendre, construire et faire évoluer votre carrière.</p>
      <div class="footer-socials">
        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
        <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
      </div>
    </div>

    <div class="footer-col">
      <h4>Liens utiles</h4>
      <a href="<?= $base ?>index.php">Accueil</a>
      <a href="<?= $base ?>index.php?page=formations">Nos formations</a>
      <a href="<?= $base ?>index.php?page=certificats">Nos certificats</a>
    </div>

    <div class="footer-col">
      <h4>Ressources</h4>
      <a href="#">Centre d'aide</a>
      <a href="#">FAQ</a>
      <a href="#">Conditions d'utilisation</a>
      <a href="#">Politique de confidentialité</a>
    </div>

    <div class="footer-col">
      <h4>Contact</h4>
      <p><a href="mailto:support@learn.com">support@learn.com</a></p>
      <p><a href="tel:+21612345678">+216 12 345 678</a></p>
      <p>Tunis, Tunisie</p>
    </div>

  </div>
  <p class="copyright">© <?= date('Y') ?> Learn · Build · Scale — Tous droits réservés.</p>
</footer>

</body>
</html>
