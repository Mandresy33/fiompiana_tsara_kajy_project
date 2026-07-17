<?php
// src/views/farmer/project_form.php
// Variables : $types, $error, $old
$old = $old ?? [];
?>
<div class="fm">
  <div class="fm__head">
    <div>
      <p class="fm__eyebrow">Espace Éleveur</p>
      <h2 class="fm__pagetitle">Nouveau projet d'élevage</h2>
    </div>
    <a href="/farmer/projects" class="fm__back">← Retour</a>
  </div>

  <div class="fm__panel fm__panel--form">
    <?php if ($error): ?>
      <div class="fm__form-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="/farmer/projects/new">
      <div class="fm__form-grid">

        <div class="fm__form-field">
          <label class="fm__form-label">Nom du projet</label>
          <input type="text" name="name" required class="fm__form-input"
                 value="<?= htmlspecialchars($old['name'] ?? '') ?>"
                 placeholder="Ex: Élevage de poulets de chair — Lot 1">
        </div>

        <div class="fm__form-field">
          <label class="fm__form-label">Type d'élevage</label>
          <select name="types" required class="fm__form-select">
            <option value="">— Choisir un type —</option>
            <?php foreach ($types as $t): ?>
              <option value="<?= $t['id'] ?>" <?= (($old['typeId'] ?? null) == $t['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($t['wording']) ?>
                (cycle <?= (int)$t['day_cycle_duration'] ?>j, poids cible <?= (int)$t['target_sales_weight'] ?>kg)
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="fm__form-field">
          <label class="fm__form-label">Budget initial (Ar)</label>
          <input type="number" name="inital_budget" step="0.01" min="0" required
                 class="fm__form-input"
                 value="<?= htmlspecialchars($old['initialBudget'] ?? '') ?>"
                 placeholder="Ex: 500000">
        </div>

        <div class="fm__form-field">
          <label class="fm__form-label">Localisation de la zone d'élevage</label>
          <input type="text" name="area_localisation" required class="fm__form-input"
                 value="<?= htmlspecialchars($old['areaLocalisation'] ?? '') ?>"
                 placeholder="Ex: Ambatolampy, Vakinankaratra">
        </div>

        <div class="fm__form-field">
          <label class="fm__form-label">Date de fin prévue (optionnel)</label>
          <input type="date" name="expected_end_date" class="fm__form-input"
                 value="<?= htmlspecialchars($old['expectedEndDate'] ?? '') ?>">
        </div>

        <div class="fm__form-field fm__form-field--full">
          <label class="fm__form-label">Objectif commercial</label>
          <textarea name="objectif" class="fm__form-textarea" rows="3" required
                    placeholder="Ex: Produire 200 poulets pour la période des fêtes de fin d'année"><?= htmlspecialchars($old['objectif'] ?? '') ?></textarea>
        </div>

      </div>

      <div class="fm__form-actions">
        <button type="submit" class="fm__cta">Lancer la simulation</button>
        <a href="/farmer/projects" class="fm__btn-ghost">Annuler</a>
      </div>
    </form>
  </div>
</div>
