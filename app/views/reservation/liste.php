<?php $pageTitle = 'Mes réservations'; require_once __DIR__ . '/../layout/header.php'; ?>
<div class="container">
  <div class="page-header">
    <h2>Mes réservations</h2>
    <a href="<?= BASE_URL ?>index.php?page=nouvelle_reservation" class="btn btn-primary">+ Nouvelle réservation</a>
  </div>

  <?php if (empty($reservations)): ?>
  <div class="empty-state">
    <span class="empty-icon">🅿️</span>
    <p>Aucune réservation pour le moment.</p>
    <a href="<?= BASE_URL ?>index.php?page=nouvelle_reservation" class="btn btn-primary">Réserver une place</a>
  </div>
  <?php else: ?>
  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th>#</th><th>Place</th><th>Type</th><th>Début</th><th>Fin</th><th>Montant</th><th>Statut</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($reservations as $r): ?>
        <tr>
          <td><?= $r['id'] ?></td>
          <td><span class="badge badge-place"><?= htmlspecialchars($r['place_numero']) ?></span></td>
          <td><?= ucfirst($r['place_type']) ?></td>
          <td><?= date('d/m/Y H:i', strtotime($r['date_debut'])) ?></td>
          <td><?= date('d/m/Y H:i', strtotime($r['date_fin'])) ?></td>
          <td><strong><?= number_format($r['montant'], 2) ?>€</strong></td>
          <td><?php include __DIR__ . '/../_partials/statut_badge.php'; ?></td>
          <td class="actions">
            <?php if ($r['statut'] === 'en_attente'): ?>
            <a href="<?= BASE_URL ?>index.php?page=paiement&reservation_id=<?= $r['id'] ?>" class="btn btn-sm btn-primary">Payer</a>
            <a href="<?= BASE_URL ?>index.php?page=modifier_reservation&id=<?= $r['id'] ?>" class="btn btn-sm btn-outline">Modifier</a>
            <?php endif; ?>
            <?php if (in_array($r['statut'], ['en_attente', 'confirmee'])): ?>
            <a href="<?= BASE_URL ?>index.php?page=annuler_reservation&id=<?= $r['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Annuler cette réservation ?')">Annuler</a>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
