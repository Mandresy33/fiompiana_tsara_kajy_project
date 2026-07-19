<?php
// src/views/farmer/monitoring.php
// Variables : $project, $entries, $error
?>
<div class="fm">

  <div class="fm__head">
    <div>
      <p class="fm__eyebrow">Suivi journalier</p>
      <h2 class="fm__pagetitle"><?= htmlspecialchars($project['name']) ?></h2>
    </div>
    <a href="/farmer/projects/<?= $project['id'] ?>" class="fm__back">← Dashboard</a>
  </div>

  <?php if ($project_status !== \App\Core\Enums::STATUS_IN_PROGRESS): ?>
    <div class="fm__form-error">
      Le suivi journalier n'est disponible que pour un projet <strong>Démarré</strong>.
      Ce projet est actuellement « <?= htmlspecialchars($project['status']) ?> ».
    </div>
  <?php else: ?>

  <div class="fm__panel fm__panel--form">
    <?php if (!empty($error)): ?>
      <div class="fm__form-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="/farmer/projects/<?= $project['id'] ?>/monitoring">
      <div class="fm__form-grid">

        <div class="fm__form-field">
          <label class="fm__form-label">Date</label>
          <input type="date" name="monitoring_date" required class="fm__form-input"
                 value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>">
        </div>

        <div class="fm__form-field">
          <label class="fm__form-label">Nombre de morts (jour)</label>
          <input type="number" name="mortality_number" min="0" value="0" class="fm__form-input">
        </div>

        <div class="fm__form-field">
          <label class="fm__form-label">Quantité d'aliment (kg)</label>
          <input type="number" name="food_quantity" min="0" step="0.01" value="0" class="fm__form-input">
        </div>

        <div class="fm__form-field">
          <label class="fm__form-label">Dépense additionnelle (Ar)</label>
          <input type="number" name="additional_expense" min="0" step="0.01" value="0" class="fm__form-input">
        </div>

        <div class="fm__form-field fm__form-field--full">
          <label class="fm__form-label">Remarque (optionnel)</label>
          <textarea name="remark" class="fm__form-textarea" rows="2"
                    placeholder="Ex: Vaccination effectuée, chaleur inhabituelle..."></textarea>
        </div>

      </div>

      <div class="fm__form-actions">
        <button type="submit" class="fm__cta">Enregistrer le suivi</button>
      </div>
    </form>
  </div>

  <?php endif; ?>

  <div class="fm__panel fm__panel--full">
    <div class="fm__panel-head">
      <span class="fm__panel-title">Historique du suivi</span>
    </div>
    <?php if (empty($entries)): ?>
      <p class="fm__empty">Aucun suivi enregistré pour l'instant.</p>
    <?php else: ?>
      <table class="fm__table">
        <thead>
          <tr><th>Date</th><th>Morts</th><th>Aliment (kg)</th><th>Dépense (Ar)</th><th>Remarque</th></tr>
        </thead>
        <tbody>
          <?php foreach ($entries as $e): ?>
            <tr>
              <td><?= date('d/m/Y', strtotime($e['monitoringDate'])) ?></td>
              <td><?= (int)$e['mortality_number'] ?></td>
              <td><?= number_format((float)$e['food_quantity'], 1) ?></td>
              <td><?= number_format((float)$e['additionalExpense'], 0, ',', ' ') ?></td>
              <td><?= htmlspecialchars($e['remark'] ?? '—') ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>

</div>
