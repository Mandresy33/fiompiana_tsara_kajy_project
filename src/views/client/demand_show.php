<?php
// src/views/client/demand_show.php
// Variable : $demand
?>
<div class="fm">
  <div class="fm__head">
    <div>
      <p class="fm__eyebrow">Espace Client — E-vidy</p>
      <h2 class="fm__pagetitle"><?= htmlspecialchars($demand['product_name']) ?></h2>
    </div>
    <a href="/client/demands" class="fm__back">← Retour</a>
  </div>

  <div class="fm__panel fm__panel--form">
    <table class="fm__table">
      <tbody>
        <tr><td class="fm__table-name">Catégorie</td><td><?= htmlspecialchars($demand['category_name']) ?></td></tr>
        <tr><td class="fm__table-name">Quantité souhaitée</td><td><?= (float)$demand['quantity'] ?></td></tr>
        <tr><td class="fm__table-name">Prix proposé</td>
            <td><?= number_format((float)$demand['unit_price'], 0, ',', ' ') ?> Ar / unité</td></tr>
        <tr><td class="fm__table-name">Statut</td>
            <td>
              <span class="fm__badge <?= $demand['isAvailable'] ? 'fm__badge--in_progress' : 'fm__badge--finished' ?>">
                <?= $demand['isAvailable'] ? 'Ouverte — visible par les éleveurs' : 'Prise en charge par un éleveur' ?>
              </span>
            </td></tr>
      </tbody>
    </table>

    <?php if ($demand['isAvailable']): ?>
      <div class="fm__form-actions">
        <a href="/client/demands/<?= (int)$demand['id'] ?>/edit" class="fm__cta">Modifier</a>
        <form method="POST" action="/client/demands/<?= (int)$demand['id'] ?>/delete"
              onsubmit="return confirm('Retirer cette demande ?');">
          <button type="submit" class="fm__btn-ghost">Retirer la demande</button>
        </form>
      </div>
    <?php endif; ?>
  </div>
</div>
