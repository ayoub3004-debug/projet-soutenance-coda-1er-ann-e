<?php $pageTitle = 'Tableau de bord'; require_once __DIR__ . '/../layout/header.php'; ?>
<div class="container">
  <div class="page-header">
    <h2>Bonjour, <?= htmlspecialchars($user['nom']) ?> 👋</h2>
    <a href="<?= BASE_URL ?>index.php?page=nouvelle_reservation" class="btn btn-primary">+ Nouvelle réservation</a>
  </div>

  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-icon">🅿️</div>
      <div class="stat-info">
        <span class="stat-number"><?= count($reservations) ?></span>
        <span class="stat-label">Réservations totales</span>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">✅</div>
      <div class="stat-info">
        <span class="stat-number"><?= count(array_filter($reservations, fn($r) => $r['statut'] === 'confirmee')) ?></span>
        <span class="stat-label">Confirmées</span>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">⏳</div>
      <div class="stat-info">
        <span class="stat-number"><?= count(array_filter($reservations, fn($r) => $r['statut'] === 'en_attente')) ?></span>
        <span class="stat-label">En attente</span>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">🔔</div>
      <div class="stat-info">
        <span class="stat-number"><?= $nbNonLues ?></span>
        <span class="stat-label">Notifications</span>
      </div>
    </div>
  </div>

  <?php if (!empty($prochaines)): ?>
  <div class="section-card">
    <h3>Prochaines réservations</h3>
    <div class="table-responsive">
      <table class="table">
        <thead><tr><th>Place</th><th>Début</th><th>Fin</th><th>Montant</th><th>Statut</th></tr></thead>
        <tbody>
          <?php foreach ($prochaines as $r): ?>
          <tr>
            <td><span class="badge badge-place"><?= htmlspecialchars($r['place_numero']) ?></span></td>
            <td><?= date('d/m/Y H:i', strtotime($r['date_debut'])) ?></td>
            <td><?= date('d/m/Y H:i', strtotime($r['date_fin'])) ?></td>
            <td><strong><?= number_format($r['montant'], 2) ?>€</strong></td>
            <td><?php include __DIR__ . '/../_partials/statut_badge.php'; ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
  <?php endif; ?>

  <?php if (!empty($notifications)): ?>
  <div class="section-card">
    <h3>Dernières notifications</h3>
    <div class="notif-list">
      <?php foreach (array_slice($notifications, 0, 5) as $n): ?>
      <div class="notif-item <?= $n['lu'] ? '' : 'notif-unread' ?>">
        <span class="notif-icon"><?= $n['type'] === 'paiement' ? '💳' : '🔔' ?></span>
        <div class="notif-content">
          <p><?= htmlspecialchars($n['message']) ?></p>
          <small><?= date('d/m/Y H:i', strtotime($n['date_creation'])) ?></small>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <a href="<?= BASE_URL ?>index.php?page=notifications" class="btn btn-sm btn-outline">Voir tout</a>
  </div>
  <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
