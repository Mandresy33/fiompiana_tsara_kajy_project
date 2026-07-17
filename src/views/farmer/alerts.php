<?php
// src/views/farmer/alerts.php
// Variables : $alerts, $levelLabels, $typeLabels
?>
<div class="fm">

  <div class="fm__head">
    <div>
      <p class="fm__eyebrow">Espace Éleveur</p>
      <h2 class="fm__pagetitle">Centre d'alertes</h2>
    </div>
  </div>

  <div class="fm__panel fm__panel--full">
    <?php if (empty($alerts)): ?>
      <p class="fm__empty">Aucune alerte pour l'instant. Tout va bien !</p>
    <?php else: ?>
      <?php foreach ($alerts as $a): ?>
        <div class="fm__alert fm__alert--<?= $a['level'] ?> <?= $a['read'] ? 'fm__alert--read' : '' ?>">
          <div class="fm__alert-icon">
            <?php if ($a['level'] === 'critical'): ?>⛔<?php elseif ($a['level'] === 'warning'): ?>⚠️<?php else: ?>ℹ️<?php endif; ?>
          </div>
          <div class="fm__alert-body">
            <div class="fm__alert-meta">
              <span class="fm__alert-type"><?= htmlspecialchars($typeLabels[$a['alert_type']] ?? $a['alert_type']) ?></span>
              <span class="fm__alert-project"><?= htmlspecialchars($a['project_name']) ?></span>
              <span class="fm__alert-date"><?= date('d/m/Y H:i', strtotime($a['alertDate'])) ?></span>
            </div>
            <p class="fm__alert-message"><?= htmlspecialchars($a['message']) ?></p>
          </div>
          <?php if (!$a['read']): ?>
            <form method="POST" action="/farmer/alerts/<?= $a['id'] ?>/read">
              <button type="submit" class="fm__btn-ghost fm__btn-ghost--sm">Marquer lu</button>
            </form>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

</div>
