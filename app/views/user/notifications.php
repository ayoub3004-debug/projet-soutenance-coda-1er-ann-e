<?php $pageTitle = 'Notifications'; require_once __DIR__ . '/../layout/header.php'; ?>
<div class="container">
  <div class="page-header"><h2>🔔 Notifications</h2></div>
  <?php if (empty($notifications)): ?>
  <div class="empty-state">
    <span class="empty-icon">🔔</span>
    <p>Aucune notification.</p>
  </div>
  <?php else: ?>
  <div class="notif-list-full">
    <?php foreach ($notifications as $n): ?>
    <div class="notif-item-full">
      <span class="notif-icon-lg"><?= $n['type'] === 'paiement' ? '💳' : ($n['type'] === 'rappel' ? '⏰' : '🔔') ?></span>
      <div class="notif-content">
        <p><?= htmlspecialchars($n['message']) ?></p>
        <small><?= date('d/m/Y à H:i', strtotime($n['date_creation'])) ?></small>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
