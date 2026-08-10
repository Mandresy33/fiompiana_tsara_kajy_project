<?php // src/views/admin/training_form.php
$isEdit = !empty($training);
$action = $isEdit ? "/admin/trainings/{$training['id']}/edit" : '/admin/trainings/new';
?>

<div class="fm">
  <div class="admin-page__head">
    <div>
      <p class="admin-page__eyebrow">Espace Administration</p>
      <h2 class="admin-page__title"><?= $isEdit ? 'Modifier la formation' : 'Ajouter une nouvelle formation' ?></h2>
    </div>
    <a href="/admin/trainings" class="admin-back-link">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M11 18l-6-6 6-6"/></svg>
      Retour aux formations
    </a>
  </div>

  <div class="admin-panel" style="max-width:800px;">
    <?php if ($error): ?>
      <div class="admin-alert admin-alert--error">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16h.01"/></svg>
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="<?= htmlspecialchars($action) ?>">

      <div class="admin-form-group">
        <label class="admin-form-label">Type d'élevage associé *</label>
        <select name="livestock_type_id" required class="admin-form-select">
          <option value="">— Sélectionner le type d'élevage —</option>
          <?php foreach ($types as $type): ?>
            <option value="<?= (int)$type['id'] ?>"
                    <?= (($training['liveStockType_id'] ?? null) == $type['id']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($type['wording']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="admin-form-group">
        <label class="admin-form-label">Titre de la formation / guide *</label>
        <input type="text" name="title" required
               class="admin-form-input"
               value="<?= htmlspecialchars((string)($training['title'] ?? '')) ?>"
               placeholder="Ex : Bonnes pratiques de vaccination chez les volailles">
      </div>

      <div class="admin-form-group">
        <label class="admin-form-label">Contenu détaillé de la fiche *</label>
        <textarea name="content" rows="12" required
                  class="admin-form-textarea"
                  placeholder="Rédigez ici le guide technique, la conduite d'élevage, l'alimentation et la santé des animaux..."><?= htmlspecialchars((string)($training['content'] ?? '')) ?></textarea>
      </div>

      <div style="display:flex; justify-content:flex-end; gap:0.75rem;">
        <a href="/admin/trainings" class="admin-btn admin-btn--ghost">Annuler</a>
        <button type="submit" class="admin-btn admin-btn--success"><?= $isEdit ? 'Enregistrer' : 'Créer la formation' ?></button>
      </div>
    </form>
  </div>
</div>
