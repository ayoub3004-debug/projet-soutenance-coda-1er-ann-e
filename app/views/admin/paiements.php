<?php $pageTitle = 'Paiements'; require_once __DIR__ . '/../layout/header.php'; ?>
<div class="container">
  <div class="page-header"><h2>Gestion des paiements</h2></div>
  <div class="stats-grid">
    <div class="stat-card stat-gold">
      <div class="stat-icon">💰</div>
      <div class="stat-info">
        <span class="stat-number"><?= number_format($stats['revenus'] ?? 0, 2) ?>€</span>
        <span class="stat-label">Revenus totaux</span>
      </div>
    </div>
    <div class="stat-card stat-green">
      <div class="stat-icon">✅</div>
      <div class="stat-info">
        <span class="stat-number"><?= $stats['payes'] ?? 0 ?></span>
        <span class="stat-label">Paiements reçus</span>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">↩️</div>
      <div class="stat-info">
        <span class="stat-number"><?= $stats['rembourses'] ?? 0 ?></span>
        <span class="stat-label">Remboursements</span>
      </div>
    </div>
  </div>
  <div class="table-responsive">
    <table class="table">
      <thead><tr><th>#</th><th>Référence</th><th>Utilisateur</th><th>Place</th><th>Montant</th><th>Méthode</th><th>Statut</th><th>Date</th></tr></thead>
      <tbody>
        <?php foreach ($paiements as $p): ?>
        <tr>
          <td><?= $p['id'] ?></td>
          <td><code><?= htmlspecialchars($p['reference']) ?></code></td>
          <td><?= htmlspecialchars($p['utilisateur_nom']) ?></td>
          <td><span class="badge badge-place"><?= htmlspecialchars($p['place_numero']) ?></span></td>
          <td><strong><?= number_format($p['montant'], 2) ?>€</strong></td>
          <td><?= ucfirst($p['methode']) ?></td>
          <td><span class="badge <?= $p['statut'] === 'paye' ? 'badge-success' : 'badge-warning' ?>"><?= ucfirst($p['statut']) ?></span></td>
          <td><?= date('d/m/Y H:i', strtotime($p['date_paiement'])) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
