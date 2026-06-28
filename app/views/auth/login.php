<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Connexion — GestionParking</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>css/style.css" />
</head>
<body class="auth-page">
<div class="auth-container">
  <div class="auth-card">
    <div class="auth-brand">
      <span class="brand-icon-lg">P</span>
      <h1>GestionParking</h1>
      <p>Connectez-vous à votre espace</p>
    </div>
    <?php if (!empty($errors)): ?>
    <div class="alert alert-error">
      <?php foreach ($errors as $e): ?><p><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
    </div>
    <?php endif; ?>
    <?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success"><p>Compte créé avec succès ! Connectez-vous.</p></div>
    <?php endif; ?>
    <form method="POST" action="<?= BASE_URL ?>index.php?page=login" class="auth-form">
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="votre@email.fr" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" />
      </div>
      <div class="form-group">
        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" placeholder="••••••••" required />
      </div>
      <button type="submit" class="btn btn-primary btn-full">Se connecter</button>
    </form>
    <p class="auth-footer">Pas encore de compte ? <a href="<?= BASE_URL ?>index.php?page=register">S'inscrire</a></p>
    <div class="auth-demo">
      <p><strong>Comptes de démo :</strong></p>
      <p>Admin : admin@parking.fr / password</p>
      <p>User : jean@example.fr / password</p>
    </div>
  </div>
</div>
</body>
</html>
