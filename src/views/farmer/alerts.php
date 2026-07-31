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
            <?php if ($a['level'] === 'critical'): ?>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
              </svg>
            <?php elseif ($a['level'] === 'warning'): ?>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
              </svg>
            <?php else: ?>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>
              </svg>
            <?php endif; ?>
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
