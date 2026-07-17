<?php
// src/views/farmer/history.php
// Variables : $projects (terminés/annulés), $statusLabels
?>
<div class="fm">

  <div class="fm__head">
    <div>
      <p class="fm__eyebrow">Espace Éleveur</p>
      <h2 class="fm__pagetitle">Historique des projets</h2>
    </div>
  </div>

  <div class="fm__panel fm__panel--full">
    <?php if (empty($projects)): ?>
      <p class="fm__empty">Aucun projet terminé ou annulé pour l'instant.</p>
    <?php else: ?>
      <table class="fm__table">
        <thead>
          <tr>
            <th>Nom</th><th>Type</th><th>Budget initial</th>
            <th>Début</th><th>Fin prévue</th><th>Statut</th><th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($projects as $p): ?>
            <tr>
              <td class="fm__table-name"><?= htmlspecialchars($p['name']) ?></td>
              <td><?= htmlspecialchars($p['type_wording']) ?></td>
              <td><?= number_format((float)$p['inital_budget'], 0, ',', ' ') ?> Ar</td>
              <td><?= $p['begin_date'] ? date('d/m/Y', strtotime($p['begin_date'])) : '—' ?></td>
              <td><?= $p['expected_end_date'] ? date('d/m/Y', strtotime($p['expected_end_date'])) : '—' ?></td>
              <td>
                <span class="fm__badge fm__badge--<?= $p['status'] ?>">
                  <?= htmlspecialchars($statusLabels[$p['status']] ?? $p['status']) ?>
                </span>
              </td>
              <td><a href="/farmer/projects/<?= $p['id'] ?>" class="fm__action">Voir</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>

</div>
