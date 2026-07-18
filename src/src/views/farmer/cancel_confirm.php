<?php
// src/views/farmer/cancel_confirm.php
// Variables : $project, $error (optionnel)
?>
<div class="fm">

  <div class="fm__head">
    <div>
      <p class="fm__eyebrow">Annulation</p>
      <h2 class="fm__pagetitle">Annuler « <?= htmlspecialchars($project['name']) ?> »</h2>
    </div>
    <a href="/farmer/projects" class="fm__back">← Retour</a>
  </div>

  <div class="fm__panel fm__panel--form">
    <?php if (!empty($error)): ?>
      <div class="fm__form-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <p class="fm__warning-text">
      Cette action est <strong>irréversible</strong>. Le projet sera archivé en lecture seule
      et ne pourra plus être modifié ni repris.
    </p>

    <form method="POST" action="/farmer/projects/<?= $project['id'] ?>/cancel">
      <div class="fm__form-field">
        <label class="fm__form-label">
          Pour confirmer, saisissez le nom exact du projet :
          « <strong><?= htmlspecialchars($project['name']) ?></strong> »
        </label>
        <input type="text" name="confirm_name" required class="fm__form-input"
               placeholder="<?= htmlspecialchars($project['name']) ?>">
      </div>

      <div class="fm__form-actions">
        <button type="submit" class="fm__btn-danger">Confirmer l'annulation</button>
        <a href="/farmer/projects" class="fm__btn-ghost">Revenir en arrière</a>
      </div>
    </form>
  </div>

</div>
