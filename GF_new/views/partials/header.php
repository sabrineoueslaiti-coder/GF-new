<?php
// views/partials/header.php
// En-tête commun à toutes les pages de la plateforme
// Variables attendues : $pageTitle (string), $currentPage (string), $base (string)
if (!isset($base)) $base = '../';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | ' : '' ?>Learn · Build · Scale</title>
    <link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<header class="header">
  <div class="header-container">

    <div class="logo">
      <a href="<?= $base ?>index.php">
        <img src="<?= $base ?>images/logo.png" alt="Learn Build Scale">
      </a>
    </div>

    <nav class="nav">
      <a href="<?= $base ?>index.php?page=formations"
         <?= (isset($currentPage) && $currentPage === 'formations') ? 'class="active"' : '' ?>>
        Nos formations
      </a>
      <a href="<?= $base ?>index.php?page=certificats"
         <?= (isset($currentPage) && $currentPage === 'certificats') ? 'class="active"' : '' ?>>
        Nos certificats
      </a>
    </nav>

    <div class="search-bar">
      <form action="<?= $base ?>index.php" method="GET">
        <input type="hidden" name="page" value="formations">
        <input type="text" name="search" placeholder="Que souhaitez-vous apprendre ?"
               value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
        <button type="submit"><i class="fas fa-search"></i></button>
      </form>
    </div>

    <a href="<?= $base ?>index.php?page=inscription" class="btn-inscrire">
      S'inscrire gratuitement
    </a>

  </div>
</header>
