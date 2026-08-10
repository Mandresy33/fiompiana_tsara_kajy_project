<?php // src/views/admin/trainings.php ?>

<div class="fm">
  <div class="admin-page__head">
    <div>
      <p class="admin-page__eyebrow">Espace Administration</p>
      <h2 class="admin-page__title">Formations & fiches techniques</h2>
    </div>
    <a href="/admin/trainings/new" class="admin-btn admin-btn--success">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
      Ajouter une formation
    </a>
  </div>

  <?php if (!empty($success)): ?>
    <div class="admin-alert admin-alert--success">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
      <?= htmlspecialchars($success) ?>
    </div>
  <?php endif; ?>

  <?php if (!empty($error)): ?>
    <div class="admin-alert admin-alert--error">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16h.01"/></svg>
      <?= htmlspecialchars($error) ?>
    </div>
  <?php endif; ?>

  <div class="admin-panel">
    <?php if (empty($trainings)): ?>
      <p class="admin-table__empty">Aucune formation enregistrée dans la base de données.</p>
    <?php else: ?>
      <table class="admin-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Titre de la formation / guide</th>
            <th>Type d'élevage</th>
            <th>Extrait du contenu</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($trainings as $t): ?>
            <tr>
              <td>#<?= (int)$t['id'] ?></td>
              <td><strong><?= htmlspecialchars($t['title']) ?></strong></td>
              <td><span class="admin-badge admin-badge--success"><?= htmlspecialchars($t['livestock_type_name'] ?? 'Élevage') ?></span></td>
              <td style="color:var(--admin-text-muted); font-size:0.85rem; max-width:320px;">
                <?= htmlspecialchars(mb_strimwidth(strip_tags($t['content']), 0, 90, '...')) ?>
              </td>
              <td class="admin-table-actions-cell">
                <div class="admin-table-actions">
                  <a href="/admin/trainings/<?= (int)$t['id'] ?>/edit" class="admin-btn--link">Modifier</a>
                  <a href="/guide/<?= (int)$t['id'] ?>" target="_blank" class="admin-btn--link" style="color:var(--admin-text-muted);">Aperçu</a>
                  <form method="POST" action="/admin/trainings/<?= (int)$t['id'] ?>/delete" onsubmit="return confirm('Supprimer cette formation ?');" style="display:inline;">
                    <button type="submit" class="admin-btn--link is-danger">Supprimer</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>
