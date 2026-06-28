<?php $pageTitle = 'Gestion des places'; require_once __DIR__ . '/../layout/header.php'; ?>
<div class="container">
  <div class="page-header">
    <h2>Gestion des places</h2>
    <button class="btn btn-primary" onclick="toggleModal('modal-creer')">+ Ajouter une place</button>
  </div>
  <?php if ($success): ?><div class="alert alert-success">Opération réussie !</div><?php endif; ?>
  <?php if (!empty($errors)): ?><div class="alert alert-error"><?php foreach ($errors as $e): ?><p><?= htmlspecialchars($e) ?></p><?php endforeach; ?></div><?php endif; ?>

  <div class="table-responsive">
    <table class="table">
      <thead><tr><th>Numéro</th><th>Type</th><th>Statut</th><th>Tarif/h</th><th>Tarif nuit</th><th>Tarif W-E</th><th>Description</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($places as $p): ?>
        <tr>
          <td><strong><?= htmlspecialchars($p['numero']) ?></strong></td>
          <td><?= ucfirst($p['type']) ?></td>
          <td><span class="badge <?= $p['statut'] === 'libre' ? 'badge-success' : 'badge-danger' ?>"><?= ucfirst($p['statut']) ?></span></td>
          <td><?= $p['tarif_heure'] ?>€</td>
          <td><?= $p['tarif_nuit'] ?>€</td>
          <td><?= $p['tarif_weekend'] ?>€</td>
          <td><?= htmlspecialchars($p['description'] ?? '—') ?></td>
          <td class="actions">
            <button class="btn btn-sm btn-outline" onclick="editPlace(<?= htmlspecialchars(json_encode($p)) ?>)">Modifier</button>
            <form method="POST" style="display:inline" onsubmit="return confirm('Supprimer cette place ?')">
              <input type="hidden" name="action" value="supprimer" />
              <input type="hidden" name="id" value="<?= $p['id'] ?>" />
              <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div id="modal-creer" class="modal-overlay" style="display:none;">
  <div class="modal">
    <div class="modal-header"><h3>Ajouter une place</h3><button onclick="toggleModal('modal-creer')" class="modal-close">×</button></div>
    <form method="POST">
      <input type="hidden" name="action" value="creer" />
      <div class="modal-body">
        <div class="form-group"><label>Numéro *</label><input type="text" name="numero" placeholder="A01" required /></div>
        <div class="form-group"><label>Type</label><select name="type"><option value="normale">Normale</option><option value="handicapee">Handicapée</option><option value="reservee">Réservée</option></select></div>
        <div class="form-row">
          <div class="form-group"><label>Tarif/heure (€)</label><input type="number" name="tarif_heure" step="0.01" value="2.00" /></div>
          <div class="form-group"><label>Tarif nuit (€)</label><input type="number" name="tarif_nuit" step="0.01" value="1.00" /></div>
          <div class="form-group"><label>Tarif week-end (€)</label><input type="number" name="tarif_weekend" step="0.01" value="3.00" /></div>
        </div>
        <div class="form-group"><label>Description</label><textarea name="description" rows="2"></textarea></div>
      </div>
      <div class="modal-footer"><button type="submit" class="btn btn-primary">Ajouter</button><button type="button" onclick="toggleModal('modal-creer')" class="btn btn-outline">Annuler</button></div>
    </form>
  </div>
</div>

<div id="modal-modifier" class="modal-overlay" style="display:none;">
  <div class="modal">
    <div class="modal-header"><h3>Modifier la place</h3><button onclick="toggleModal('modal-modifier')" class="modal-close">×</button></div>
    <form method="POST">
      <input type="hidden" name="action" value="modifier" />
      <input type="hidden" name="id" id="edit-id" />
      <div class="modal-body">
        <div class="form-group"><label>Numéro *</label><input type="text" name="numero" id="edit-numero" required /></div>
        <div class="form-group"><label>Type</label><select name="type" id="edit-type"><option value="normale">Normale</option><option value="handicapee">Handicapée</option><option value="reservee">Réservée</option></select></div>
        <div class="form-row">
          <div class="form-group"><label>Tarif/heure (€)</label><input type="number" name="tarif_heure" id="edit-tarif_heure" step="0.01" /></div>
          <div class="form-group"><label>Tarif nuit (€)</label><input type="number" name="tarif_nuit" id="edit-tarif_nuit" step="0.01" /></div>
          <div class="form-group"><label>Tarif week-end (€)</label><input type="number" name="tarif_weekend" id="edit-tarif_weekend" step="0.01" /></div>
        </div>
        <div class="form-group"><label>Description</label><textarea name="description" id="edit-description" rows="2"></textarea></div>
      </div>
      <div class="modal-footer"><button type="submit" class="btn btn-primary">Enregistrer</button><button type="button" onclick="toggleModal('modal-modifier')" class="btn btn-outline">Annuler</button></div>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
