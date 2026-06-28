<?php $pageTitle = 'Dashboard Admin'; require_once __DIR__ . '/../layout/header.php'; ?>
<div class="container">
  <div class="page-header">
    <h2>Tableau de bord Administrateur</h2>
    <span class="badge badge-admin">Admin</span>
  </div>

  <div class="stats-grid">
    <div class="stat-card stat-blue">
      <div class="stat-icon">🅿️</div>
      <div class="stat-info">
        <span class="stat-number"><?= $statsPlaces['total'] ?></span>
        <span class="stat-label">Places totales</span>
        <span class="stat-sub"><?= $statsPlaces['libres'] ?> libres / <?= $statsPlaces['occupees'] ?> occupées</span>
      </div>
    </div>
    <div class="stat-card stat-green">
      <div class="stat-icon">📋</div>
      <div class="stat-info">
        <span class="stat-number"><?= $statsReservations['total'] ?></span>
        <span class="stat-label">Réservations</span>
        <span class="stat-sub"><?= $statsReservations['en_attente'] ?> en attente</span>
      </div>
    </div>
    <div class="stat-card stat-purple">
      <div class="stat-icon">👥</div>
      <div class="stat-info">
        <span class="stat-number"><?= count($utilisateurs) ?></span>
        <span class="stat-label">Utilisateurs</span>
        <span class="stat-sub"><?= count(array_filter($utilisateurs, fn($u) => $u['actif'])) ?> actifs</span>
      </div>
    </div>
    <div class="stat-card stat-gold">
      <div class="stat-icon">💰</div>
      <div class="stat-info">
        <span class="stat-number"><?= number_format($statsPaiements['revenus'] ?? 0, 2) ?>€</span>
        <span class="stat-label">Revenus totaux</span>
        <span class="stat-sub"><?= $statsPaiements['total'] ?> paiements</span>
      </div>
    </div>
  </div>

  <div class="grid-2">
    <div class="section-card">
      <h3>Répartition des places</h3>
      <div class="progress-list">
        <div class="progress-item">
          <span>Normales</span>
          <div class="progress-bar"><div class="progress-fill" style="width:<?= $statsPlaces['total'] > 0 ? ($statsPlaces['normales']/$statsPlaces['total']*100) : 0 ?>%"></div></div>
          <span><?= $statsPlaces['normales'] ?></span>
        </div>
        <div class="progress-item">
          <span>Handicapées</span>
          <div class="progress-bar"><div class="progress-fill progress-blue" style="width:<?= $statsPlaces['total'] > 0 ? ($statsPlaces['handicapees']/$statsPlaces['total']*100) : 0 ?>%"></div></div>
          <span><?= $statsPlaces['handicapees'] ?></span>
        </div>
        <div class="progress-item">
          <span>Réservées</span>
          <div class="progress-bar"><div class="progress-fill progress-purple" style="width:<?= $statsPlaces['total'] > 0 ? ($statsPlaces['reservees']/$statsPlaces['total']*100) : 0 ?>%"></div></div>
          <span><?= $statsPlaces['reservees'] ?></span>
        </div>
      </div>
    </div>
    <div class="section-card">
      <h3>Réservations par statut</h3>
      <div class="progress-list">
        <div class="progress-item">
          <span>En attente</span>
          <div class="progress-bar"><div class="progress-fill progress-warning" style="width:<?= $statsReservations['total'] > 0 ? ($statsReservations['en_attente']/$statsReservations['total']*100) : 0 ?>%"></div></div>
          <span><?= $statsReservations['en_attente'] ?></span>
        </div>
        <div class="progress-item">
          <span>Confirmées</span>
          <div class="progress-bar"><div class="progress-fill" style="width:<?= $statsReservations['total'] > 0 ? ($statsReservations['confirmees']/$statsReservations['total']*100) : 0 ?>%"></div></div>
          <span><?= $statsReservations['confirmees'] ?></span>
        </div>
        <div class="progress-item">
          <span>Terminées</span>
          <div class="progress-bar"><div class="progress-fill progress-blue" style="width:<?= $statsReservations['total'] > 0 ? ($statsReservations['terminees']/$statsReservations['total']*100) : 0 ?>%"></div></div>
          <span><?= $statsReservations['terminees'] ?></span>
        </div>
      </div>
    </div>
  </div>

  <div class="quick-actions">
    <a href="<?= BASE_URL ?>index.php?page=admin_places" class="quick-btn">🅿️ Gérer les places</a>
    <a href="<?= BASE_URL ?>index.php?page=admin_reservations" class="quick-btn">📋 Gérer les réservations</a>
    <a href="<?= BASE_URL ?>index.php?page=admin_utilisateurs" class="quick-btn">👥 Gérer les utilisateurs</a>
    <a href="<?= BASE_URL ?>index.php?page=admin_paiements" class="quick-btn">💰 Voir les paiements</a>
  </div>
</div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
