<?php
// src/views/farmer/projects.php
// Variables : $projects, $counts, $currentFilter, $statusLabels
?>
<div class="fm">

  <div class="fm__head">
    <div>
      <p class="fm__eyebrow">Espace Éleveur</p>
      <h2 class="fm__pagetitle">Mes projets</h2>
    </div>
    <a href="/farmer/projects/new" class="fm__cta">+ Nouveau projet</a>
  </div>

  <!-- KPI par statut -->
  <div class="fm__kpi">
    <a href="/farmer/projects" class="fm__kpi-card <?= !$currentFilter ? 'fm__kpi-card--active' : '' ?>">
      <span class="fm__kpi-label">Tous</span>
      <span class="fm__kpi-value"><?= array_sum($counts) ?></span>
    </a>
    <?php foreach ($statusLabels as $key => $label): ?>
      <a href="/farmer/projects?status=<?= urlencode($key) ?>"
         class="fm__kpi-card fm__kpi-card--<?= $key ?> <?= $currentFilter === $key ? 'fm__kpi-card--active' : '' ?>">
        <span class="fm__kpi-label"><?= htmlspecialchars($label) ?></span>
        <span class="fm__kpi-value"><?= (int)($counts[$key] ?? 0) ?></span>
      </a>
    <?php endforeach; ?>
  </div>

  <!-- Liste des projets -->
  <div class="fm__panel fm__panel--full">
    <?php if (empty($projects)): ?>
      <p class="fm__empty">Aucun projet pour l'instant. Créez votre premier projet d'élevage.</p>
    <?php else: ?>
      <table class="fm__table">
        <thead>
          <tr>
            <th>Nom</th><th>Type</th><th>Localisation</th>
            <th>Budget initial</th><th>Statut</th><th>Créé le</th><th></th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($projects as $p): ?>
          <tr>
            <td class="fm__table-name"><?= htmlspecialchars($p['name']) ?></td>
            <td><?= htmlspecialchars($p['type_wording']) ?></td>
            <td><?= htmlspecialchars($p['area_localisation'] ?? '—') ?></td>
            <td><?= number_format((float)$p['inital_budget'], 0, ',', ' ') ?> Ar</td>
            <td>
              <span class="fm__badge fm__badge--<?= $p['status'] ?>">
                <?= htmlspecialchars($statusLabels[$p['status']] ?? $p['status']) ?>
              </span>
            </td>
            <td><?= date('d/m/Y', strtotime($p['creation_date'])) ?></td>
            <td>
              <?php if ($p['status'] === \App\Core\Enums::STATUS_NOT_STARTED): ?>
                <a href="/farmer/projects/<?= $p['id'] ?>/simulation" class="fm__action">Voir simulation</a>
              <?php else: ?>
                <a href="/farmer/projects/<?= $p['id'] ?>" class="fm__action">Tableau de bord</a>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>

</div>
