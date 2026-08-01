<?php // src/views/admin/trainings.php ?>

<div class="fm">
  <div class="fm__head">
    <div>
      <p class="fm__eyebrow">Espace Administration</p>
      <h2 class="fm__pagetitle">Formations & Fiches Techniques (table trainings)</h2>
    </div>
    <a href="/admin/trainings/new" class="fm__cta" style="background:#16a34a;">+ Ajouter une formation</a>
  </div>

  <?php if (!empty($success)): ?>
    <div style="background:#e6f4ea; color:#137333; padding:0.85rem 1.25rem; border-radius:8px; margin-bottom:1.5rem; font-weight:500; border:1px solid #ceead6;">
      <?= htmlspecialchars($success) ?>
    </div>
  <?php endif; ?>

  <?php if (!empty($error)): ?>
    <div style="background:#fce8e6; color:#c5221f; padding:0.85rem 1.25rem; border-radius:8px; margin-bottom:1.5rem; font-weight:500; border:1px solid #fad2cf;">
      <?= htmlspecialchars($error) ?>
    </div>
  <?php endif; ?>

  <div class="fm__panel" style="background:#fff; padding:1.5rem; border-radius:12px; border:1px solid #e2e8f0;">
    <?php if (empty($trainings)): ?>
      <p style="text-align:center; padding:2rem; color:#64748b;">Aucune formation enregistrée dans la base de données.</p>
    <?php else: ?>
      <table class="fm__table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Titre de la Formation / Guide</th>
            <th>Type d'Élevage</th>
            <th>Extrait du Contenu</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($trainings as $t): ?>
            <tr>
              <td>#<?= (int)$t['id'] ?></td>
              <td><strong><?= htmlspecialchars($t['title']) ?></strong></td>
              <td>
                <span class="fm__badge" style="background:#dcfce7; color:#15803d; font-weight:600;">
                  <?= htmlspecialchars($t['livestock_type_name'] ?? 'Élevage') ?>
                </span>
              </td>
              <td style="color:#64748b; font-size:0.9rem; max-width:320px;">
                <?= htmlspecialchars(mb_strimwidth(strip_tags($t['content']), 0, 90, '...')) ?>
              </td>
              <td>
                <div style="display:flex; gap:0.5rem; align-items:center;">
                  <a href="/admin/trainings/<?= (int)$t['id'] ?>/edit" class="fm__action" style="color:#2563eb; font-weight:600;">Modifier</a>
                  <a href="/guide/<?= (int)$t['id'] ?>" target="_blank" class="fm__action" style="color:#64748b;">Aperçu</a>
                  <form method="POST" action="/admin/trainings/<?= (int)$t['id'] ?>/delete" onsubmit="return confirm('Supprimer cette formation ?');" style="display:inline;">
                    <button type="submit" style="background:none; border:none; color:#dc2626; cursor:pointer; font-weight:600;">Supprimer</button>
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
