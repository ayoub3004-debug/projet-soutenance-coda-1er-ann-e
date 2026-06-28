<?php $pageTitle = 'Gestion des utilisateurs'; require_once __DIR__ . '/../layout/header.php'; ?>
<div class="container">
  <div class="page-header"><h2>Gestion des utilisateurs</h2></div>
  <div class="table-responsive">
    <table class="table">
      <thead><tr><th>#</th><th>Nom</th><th>Email</th><th>Téléphone</th><th>Rôle</th><th>Statut</th><th>Inscription</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($utilisateurs as $u): ?>
        <tr>
          <td><?= $u['id'] ?></td>
          <td><?= htmlspecialchars($u['nom']) ?></td>
          <td><?= htmlspecialchars($u['email']) ?></td>
          <td><?= htmlspecialchars($u['telephone'] ?? '—') ?></td>
          <td><span class="badge <?= $u['role'] === 'admin' ? 'badge-admin' : 'badge-secondary' ?>"><?= ucfirst($u['role']) ?></span></td>
          <td><span class="badge <?= $u['actif'] ? 'badge-success' : 'badge-danger' ?>"><?= $u['actif'] ? 'Actif' : 'Inactif' ?></span></td>
          <td><?= date('d/m/Y', strtotime($u['date_creation'])) ?></td>
          <td class="actions">
            <?php if ($u['id'] != $_SESSION['user_id']): ?>
            <form method="POST" style="display:inline">
              <input type="hidden" name="action" value="toggle" />
              <input type="hidden" name="id" value="<?= $u['id'] ?>" />
              <button class="btn btn-sm btn-outline"><?= $u['actif'] ? 'Désactiver' : 'Activer' ?></button>
            </form>
            <form method="POST" style="display:inline" onsubmit="return confirm('Supprimer cet utilisateur ?')">
              <input type="hidden" name="action" value="supprimer" />
              <input type="hidden" name="id" value="<?= $u['id'] ?>" />
              <button class="btn btn-sm btn-danger">Supprimer</button>
            </form>
            <?php else: ?>
            <span class="text-muted">Vous</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
