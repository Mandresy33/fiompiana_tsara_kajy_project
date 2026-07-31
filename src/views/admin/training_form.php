<?php // src/views/admin/training_form.php
$isEdit = !empty($training);
$action = $isEdit ? "/admin/trainings/{$training['id']}/edit" : '/admin/trainings/new';
?>

<div class="fm">
  <div class="fm__head">
    <div>
      <p class="fm__eyebrow">Espace Administration</p>
      <h2 class="fm__pagetitle"><?= $isEdit ? 'Modifier la Formation' : 'Ajouter une nouvelle Formation' ?></h2>
    </div>
    <a href="/admin/trainings" class="fm__back">← Retour aux formations</a>
  </div>

  <div class="fm__panel fm__panel--form" style="background:#fff; padding:2rem; border-radius:12px; border:1px solid #e2e8f0; max-width:800px;">
    <?php if ($error): ?>
      <div style="background:#fee2e2; color:#dc2626; padding:0.85rem 1.25rem; border-radius:8px; margin-bottom:1.5rem; border:1px solid #fca5a5; font-weight:500;">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="<?= htmlspecialchars($action) ?>">
      <div class="fm__form-grid">

        <div class="fm__form-field fm__form-field--full" style="margin-bottom:1.25rem;">
          <label class="fm__form-label" style="display:block; font-weight:600; margin-bottom:0.4rem; color:#1e293b;">Type d'Élevage associé *</label>
          <select name="livestock_type_id" required class="fm__form-select" style="width:100%; padding:0.75rem; border:1px solid #cbd5e1; border-radius:8px; font-size:0.95rem;">
            <option value="">— Sélectionner le type d'élevage —</option>
            <?php foreach ($types as $type): ?>
              <option value="<?= (int)$type['id'] ?>"
                      <?= (($training['liveStockType_id'] ?? null) == $type['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($type['wording']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="fm__form-field fm__form-field--full" style="margin-bottom:1.25rem;">
          <label class="fm__form-label" style="display:block; font-weight:600; margin-bottom:0.4rem; color:#1e293b;">Titre de la Formation / Guide *</label>
          <input type="text" name="title" required
                 class="fm__form-input"
                 style="width:100%; padding:0.75rem; border:1px solid #cbd5e1; border-radius:8px; font-size:0.95rem;"
                 value="<?= htmlspecialchars((string)($training['title'] ?? '')) ?>"
                 placeholder="Ex: Bonnes pratiques de vaccination chez les volailles">
        </div>

        <div class="fm__form-field fm__form-field--full" style="margin-bottom:1.5rem;">
          <label class="fm__form-label" style="display:block; font-weight:600; margin-bottom:0.4rem; color:#1e293b;">Contenu détaillé de la fiche *</label>
          <textarea name="content" rows="12" required
                    class="fm__form-input"
                    style="width:100%; padding:0.75rem; border:1px solid #cbd5e1; border-radius:8px; font-size:0.95rem; font-family:inherit;"
                    placeholder="Rédigez ici le guide technique, la conduite d'élevage, l'alimentation et la santé des animaux..."><?= htmlspecialchars((string)($training['content'] ?? '')) ?></textarea>
        </div>

      </div>

      <div class="fm__form-actions" style="display:flex; justify-content:flex-end; gap:1rem;">
        <a href="/admin/trainings" class="fm__btn-ghost" style="padding:0.75rem 1.5rem; background:#f1f5f9; color:#475569; border-radius:8px; text-decoration:none; font-weight:600;">Annuler</a>
        <button type="submit" class="fm__cta" style="padding:0.75rem 1.5rem; background:#16a34a; color:#fff; border:none; border-radius:8px; font-weight:600; cursor:pointer;"><?= $isEdit ? 'Enregistrer' : 'Créer la formation' ?></button>
      </div>
    </form>
  </div>
</div>
