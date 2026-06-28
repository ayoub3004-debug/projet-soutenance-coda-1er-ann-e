<?php $pageTitle = 'Mon profil'; require_once __DIR__ . '/../layout/header.php'; ?>
<div class="container">
  <div class="page-header"><h2>Mon profil</h2></div>
  <?php if ($success): ?><div class="alert alert-success">Modifications enregistrées !</div><?php endif; ?>
  <?php if (!empty($errors)): ?><div class="alert alert-error"><?php foreach ($errors as $e): ?><p><?= htmlspecialchars($e) ?></p><?php endforeach; ?></div><?php endif; ?>
  <div class="grid-2">
    <div class="form-card">
      <h3>Informations personnelles</h3>
      <form method="POST">
        <input type="hidden" name="action" value="profil" />
        <div class="form-group">
          <label>Nom complet</label>
          <input type="text" name="nom" value="<?= htmlspecialchars($userComplet['nom']) ?>" required />
        </div>
        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" value="<?= htmlspecialchars($userComplet['email']) ?>" required />
        </div>
        <div class="form-group">
          <label>Téléphone</label>
          <input type="tel" name="telephone" value="<?= htmlspecialchars($userComplet['telephone'] ?? '') ?>" />
        </div>
        <button type="submit" class="btn btn-primary">Enregistrer</button>
      </form>
    </div>
    <div class="form-card">
      <h3>Changer le mot de passe</h3>
      <form method="POST">
        <input type="hidden" name="action" value="password" />
        <div class="form-group">
          <label>Ancien mot de passe</label>
          <input type="password" name="ancien_password" required />
        </div>
        <div class="form-group">
          <label>Nouveau mot de passe</label>
          <input type="password" name="nouveau_password" required />
        </div>
        <div class="form-group">
          <label>Confirmer le nouveau mot de passe</label>
          <input type="password" name="confirm_password" required />
        </div>
        <button type="submit" class="btn btn-primary">Changer</button>
      </form>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
