<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= $pageTitle ?? 'GestionParking' ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>css/style.css" />
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='6' fill='%230f172a'/><text x='16' y='22' text-anchor='middle' fill='%2338bdf8' font-size='16' font-weight='bold'>P</text></svg>" />
</head>
<body>

<nav class="navbar">
  <a href="<?= BASE_URL ?>index.php?page=dashboard" class="navbar-brand">
    <span class="brand-icon">P</span>
    GestionParking
  </a>
  <?php if (Auth::isLoggedIn()): ?>
  <ul class="navbar-nav">
    <li><a href="<?= BASE_URL ?>index.php?page=dashboard" class="<?= ($_GET['page'] ?? '') === 'dashboard' ? 'active' : '' ?>">Tableau de bord</a></li>
    <?php if (!Auth::isAdmin()): ?>
    <li><a href="<?= BASE_URL ?>index.php?page=mes_reservations" class="<?= ($_GET['page'] ?? '') === 'mes_reservations' ? 'active' : '' ?>">Mes réservations</a></li>
    <li><a href="<?= BASE_URL ?>index.php?page=nouvelle_reservation">+ Réserver</a></li>
    <?php else: ?>
    <li><a href="<?= BASE_URL ?>index.php?page=admin_places">Places</a></li>
    <li><a href="<?= BASE_URL ?>index.php?page=admin_reservations">Réservations</a></li>
    <li><a href="<?= BASE_URL ?>index.php?page=admin_utilisateurs">Utilisateurs</a></li>
    <li><a href="<?= BASE_URL ?>index.php?page=admin_paiements">Paiements</a></li>
    <?php endif; ?>
  </ul>
  <div class="navbar-user">
    <?php
    $notifModel = new NotificationModel();
    $nbNotif = $notifModel->getNonLues($_SESSION['user_id']);
    ?>
    <a href="<?= BASE_URL ?>index.php?page=notifications" class="notif-btn">
      🔔<?php if ($nbNotif > 0): ?><span class="notif-badge"><?= $nbNotif ?></span><?php endif; ?>
    </a>
    <a href="<?= BASE_URL ?>index.php?page=profil" class="user-btn">👤 <?= htmlspecialchars($_SESSION['nom'] ?? '') ?></a>
    <a href="<?= BASE_URL ?>index.php?page=logout" class="btn btn-sm btn-outline">Déconnexion</a>
  </div>
  <?php endif; ?>
</nav>

<main class="main-content">
<?php if (isset($_GET['success'])): ?>
<div class="alert alert-success">
  <?php
  $msgs = [
    '1' => 'Compte créé avec succès ! Vous pouvez vous connecter.',
    'paiement' => 'Paiement effectué et réservation confirmée !',
    'annulee' => 'Réservation annulée avec succès.',
    'modifiee' => 'Réservation modifiée avec succès.',
  ];
  echo $msgs[$_GET['success']] ?? 'Opération réussie !';
  ?>
</div>
<?php endif; ?>
