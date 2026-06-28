<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Inscription — GestionParking</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>css/style.css" />
</head>
<body class="auth-page">
<div class="auth-container">
  <div class="auth-card">
    <div class="auth-brand">
      <span class="brand-icon-lg">P</span>
      <h1>Créer un compte</h1>
      <p>Rejoignez GestionParking</p>
    </div>
    <?php if (!empty($errors)): ?>
    <div class="alert alert-error">
      <?php foreach ($errors as $e): ?><p><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
    </div>
    <?php endif; ?>
    <form method="POST" action="<?= BASE_URL ?>index.php?page=register" class="auth-form">
      <div class="form-group">
        <label for="nom">Nom complet</label>
        <input type="text" id="nom" name="nom" placeholder="Jean Dupont" required value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>" />
      </div>
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="votre@email.fr" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" />
      </div>
      <div class="form-group">
        <label for="telephone">Téléphone</label>
        <input type="tel" id="telephone" name="telephone" placeholder="06 00 00 00 00" value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>" />
      </div>
      <div class="form-group">
        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" placeholder="Minimum 6 caractères" required />
      </div>
      <div class="form-group">
        <label for="confirm_password">Confirmer le mot de passe</label>
        <input type="password" id="confirm_password" name="confirm_password" placeholder="••••••••" required />
      </div>
      <button type="submit" class="btn btn-primary btn-full">Créer mon compte</button>
    </form>
    <p class="auth-footer">Déjà un compte ? <a href="<?= BASE_URL ?>index.php?page=login">Se connecter</a></p>
  </div>
</div>
</body>
</html>
