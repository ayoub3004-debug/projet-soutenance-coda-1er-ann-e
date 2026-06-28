<?php $pageTitle = 'Gestion des réservations'; require_once __DIR__ . '/../layout/header.php'; ?>
<div class="container">
  <div class="page-header"><h2>Gestion des réservations</h2></div>
  <div class="filter-bar">
    <input type="text" id="search-res" placeholder="Rechercher..." oninput="filterTable()" />
    <select id="filter-statut" onchange="filterTable()">
      <option value="">Tous les statuts</option>
      <option value="en_attente">En attente</option>
      <option value="confirmee">Confirmée</option>
      <option value="annulee">Annulée</option>
      <option value="terminee">Terminée</option>
    </select>
  </div>
  <div class="table-responsive">
    <table class="table" id="table-reservations">
      <thead><tr><th>#</th><th>Utilisateur</th><th>Place</th><th>Début</th><th>Fin</th><th>Montant</th><th>Statut</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($reservations as $r): ?>
        <tr data-statut="<?= $r['statut'] ?>">
          <td><?= $r['id'] ?></td>
          <td><?= htmlspecialchars($r['utilisateur_nom']) ?><br><small><?= htmlspecialchars($r['utilisateur_email']) ?></small></td>
          <td><span class="badge badge-place"><?= htmlspecialchars($r['place_numero']) ?></span></td>
          <td><?= date('d/m/Y H:i', strtotime($r['date_debut'])) ?></td>
          <td><?= date('d/m/Y H:i', strtotime($r['date_fin'])) ?></td>
          <td><strong><?= number_format($r['montant'], 2) ?>€</strong></td>
          <td><?php include __DIR__ . '/../_partials/statut_badge.php'; ?></td>
          <td class="actions">
            <?php if ($r['statut'] === 'en_attente'): ?>
            <form method="POST" style="display:inline">
              <input type="hidden" name="action" value="confirmer" />
              <input type="hidden" name="id" value="<?= $r['id'] ?>" />
              <button class="btn btn-sm btn-primary">Confirmer</button>
            </form>
            <?php endif; ?>
            <?php if ($r['statut'] === 'confirmee'): ?>
            <form method="POST" style="display:inline">
              <input type="hidden" name="action" value="terminer" />
              <input type="hidden" name="id" value="<?= $r['id'] ?>" />
              <button class="btn btn-sm btn-outline">Terminer</button>
            </form>
            <?php endif; ?>
            <?php if (in_array($r['statut'], ['en_attente', 'confirmee'])): ?>
            <form method="POST" style="display:inline" onsubmit="return confirm('Annuler cette réservation ?')">
              <input type="hidden" name="action" value="annuler" />
              <input type="hidden" name="id" value="<?= $r['id'] ?>" />
              <button class="btn btn-sm btn-danger">Annuler</button>
            </form>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
