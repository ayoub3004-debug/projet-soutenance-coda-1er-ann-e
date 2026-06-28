<?php $pageTitle = 'Modifier la réservation'; require_once __DIR__ . '/../layout/header.php'; ?>
<div class="container">
  <div class="page-header">
    <h2>Modifier la réservation #<?= $reservation['id'] ?></h2>
  </div>
  <?php if (!empty($errors)): ?>
  <div class="alert alert-error">
    <?php foreach ($errors as $e): ?><p><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
  </div>
  <?php endif; ?>
  <div class="form-card">
    <div class="info-box">
      <p>🅿️ Place : <strong><?= htmlspecialchars($reservation['place_numero']) ?></strong></p>
      <p>📋 Type : <strong><?= ucfirst($reservation['place_type']) ?></strong></p>
    </div>
    <form method="POST" action="<?= BASE_URL ?>index.php?page=modifier_reservation&id=<?= $reservation['id'] ?>">
      <div class="form-row">
        <div class="form-group">
          <label for="date_debut">Date et heure de début</label>
          <input type="datetime-local" id="date_debut" name="date_debut" required
            value="<?= date('Y-m-d\TH:i', strtotime($reservation['date_debut'])) ?>" />
        </div>
        <div class="form-group">
          <label for="date_fin">Date et heure de fin</label>
          <input type="datetime-local" id="date_fin" name="date_fin" required
            value="<?= date('Y-m-d\TH:i', strtotime($reservation['date_fin'])) ?>" />
        </div>
      </div>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
        <a href="<?= BASE_URL ?>index.php?page=mes_reservations" class="btn btn-outline">Annuler</a>
      </div>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
