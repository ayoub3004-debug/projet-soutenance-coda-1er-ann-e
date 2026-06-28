<?php $pageTitle = 'Nouvelle réservation'; require_once __DIR__ . '/../layout/header.php'; ?>
<div class="container">
  <div class="page-header">
    <h2>Nouvelle réservation</h2>
  </div>
  <?php if (!empty($errors)): ?>
  <div class="alert alert-error">
    <?php foreach ($errors as $e): ?><p><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
  </div>
  <?php endif; ?>
  <div class="form-card">
    <form method="POST" action="<?= BASE_URL ?>index.php?page=nouvelle_reservation" id="form-reservation">
      <div class="form-group">
        <label for="place_id">Place de parking</label>
        <select name="place_id" id="place_id" required>
          <option value="">-- Sélectionner une place --</option>
          <?php foreach ($places as $p): ?>
          <option value="<?= $p['id'] ?>" <?= ($_POST['place_id'] ?? '') == $p['id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($p['numero']) ?> — <?= ucfirst($p['type']) ?> — <?= $p['tarif_heure'] ?>€/h
          </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label for="date_debut">Date et heure de début</label>
          <input type="datetime-local" id="date_debut" name="date_debut" required
            value="<?= htmlspecialchars($_POST['date_debut'] ?? '') ?>"
            min="<?= date('Y-m-d\TH:i') ?>" />
        </div>
        <div class="form-group">
          <label for="date_fin">Date et heure de fin</label>
          <input type="datetime-local" id="date_fin" name="date_fin" required
            value="<?= htmlspecialchars($_POST['date_fin'] ?? '') ?>"
            min="<?= date('Y-m-d\TH:i') ?>" />
        </div>
      </div>
      <div id="estimation" class="estimation-box" style="display:none;">
        <p>⏱ Durée : <strong id="duree-text">—</strong></p>
        <p>💰 Montant estimé : <strong id="montant-text">—</strong></p>
        <p id="dispo-text"></p>
      </div>
      <button type="submit" class="btn btn-primary btn-full">Créer la réservation</button>
    </form>
  </div>

  <div class="section-card">
    <h3>Plan des places disponibles</h3>
    <div class="places-grid">
      <?php foreach ($places as $p): ?>
      <div class="place-card place-<?= $p['type'] ?>" onclick="selectPlace(<?= $p['id'] ?>)" title="<?= htmlspecialchars($p['numero']) ?>">
        <span class="place-numero"><?= htmlspecialchars($p['numero']) ?></span>
        <span class="place-type"><?= ucfirst($p['type']) ?></span>
        <span class="place-tarif"><?= $p['tarif_heure'] ?>€/h</span>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="legende">
      <span class="leg-item"><span class="dot dot-normale"></span> Normale</span>
      <span class="leg-item"><span class="dot dot-handicapee"></span> Handicapée</span>
      <span class="leg-item"><span class="dot dot-reservee"></span> Réservée</span>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
