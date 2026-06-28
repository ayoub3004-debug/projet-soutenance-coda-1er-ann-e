<?php $pageTitle = 'Paiement'; require_once __DIR__ . '/../layout/header.php'; ?>
<div class="container">
  <div class="page-header">
    <h2>Paiement de la réservation</h2>
  </div>
  <?php if (!empty($errors)): ?>
  <div class="alert alert-error">
    <?php foreach ($errors as $e): ?><p><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
  </div>
  <?php endif; ?>
  <div class="paiement-container">
    <div class="recap-card">
      <h3>Récapitulatif</h3>
      <div class="recap-item"><span>Place</span><strong><?= htmlspecialchars($reservation['place_numero']) ?></strong></div>
      <div class="recap-item"><span>Type</span><strong><?= ucfirst($reservation['place_type']) ?></strong></div>
      <div class="recap-item"><span>Début</span><strong><?= date('d/m/Y H:i', strtotime($reservation['date_debut'])) ?></strong></div>
      <div class="recap-item"><span>Fin</span><strong><?= date('d/m/Y H:i', strtotime($reservation['date_fin'])) ?></strong></div>
      <div class="recap-item recap-total"><span>Total à payer</span><strong class="montant"><?= number_format($reservation['montant'], 2) ?>€</strong></div>
    </div>

    <div class="paiement-card">
      <h3>Choisir votre méthode de paiement</h3>
      <form method="POST" action="<?= BASE_URL ?>index.php?page=paiement&reservation_id=<?= $reservation['id'] ?>">
        <div class="methode-grid">
          <label class="methode-card">
            <input type="radio" name="methode" value="carte" required />
            <div class="methode-content">
              <span class="methode-icon">💳</span>
              <span>Carte bancaire</span>
            </div>
          </label>
          <label class="methode-card">
            <input type="radio" name="methode" value="paypal" />
            <div class="methode-content">
              <span class="methode-icon">🅿</span>
              <span>PayPal</span>
            </div>
          </label>
        </div>

        <div id="carte-fields" class="carte-fields" style="display:none;">
          <div class="form-group">
            <label>Numéro de carte (simulation)</label>
            <input type="text" placeholder="1234 5678 9012 3456" maxlength="19" id="carte-numero" />
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>Date d'expiration</label>
              <input type="text" placeholder="MM/AA" maxlength="5" />
            </div>
            <div class="form-group">
              <label>CVV</label>
              <input type="text" placeholder="123" maxlength="3" />
            </div>
          </div>
        </div>

        <button type="submit" class="btn btn-primary btn-full btn-pay">
          💳 Payer <?= number_format($reservation['montant'], 2) ?>€
        </button>
        <a href="<?= BASE_URL ?>index.php?page=mes_reservations" class="btn btn-outline btn-full">Annuler</a>
      </form>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
