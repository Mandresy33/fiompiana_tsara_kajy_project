<?php
// src/views/client/demands.php
// Variables : $demands, $counts
?>
<div class="fm">

  <div class="fm__head">
    <div>
      <p class="fm__eyebrow">Espace Client — E-vidy</p>
      <h2 class="fm__pagetitle">Mes demandes d'achat</h2>
    </div>
    <a href="/client/demands/new" class="fm__cta">+ Nouvelle demande</a>
  </div>

  <div class="fm__kpi">
    <div class="fm__kpi-card fm__kpi-card--active">
      <span class="fm__kpi-label">Ouvertes</span>
      <span class="fm__kpi-value"><?= (int)($counts['open'] ?? 0) ?></span>
    </div>
    <div class="fm__kpi-card">
      <span class="fm__kpi-label">Prises en charge</span>
      <span class="fm__kpi-value"><?= (int)($counts['closed'] ?? 0) ?></span>
    </div>
  </div>

  <div class="fm__panel fm__panel--full">
    <?php if (empty($demands)): ?>
      <p class="fm__empty">
        Vous n'avez publié aucune demande pour l'instant.
        Décrivez le produit que vous recherchez et les éleveurs intéressés pourront vous contacter.
      </p>
    <?php else: ?>
      <table class="fm__table">
        <thead>
          <tr>
            <th>Produit</th><th>Catégorie</th><th>Quantité</th>
            <th>Prix proposé</th><th>Statut</th><th></th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($demands as $d): ?>
          <tr>
            <td class="fm__table-name"><?= htmlspecialchars($d['product_name']) ?></td>
            <td><?= htmlspecialchars($d['category_name']) ?></td>
            <td><?= (float)$d['quantity'] ?></td>
            <td><?= number_format((float)$d['unit_price'], 0, ',', ' ') ?> Ar</td>
            <td>
              <span class="fm__badge <?= $d['isAvailable'] ? 'fm__badge--in_progress' : 'fm__badge--finished' ?>">
                <?= $d['isAvailable'] ? 'Ouverte' : 'Prise en charge' ?>
              </span>
            </td>
            <td>
              <a href="/client/demands/<?= (int)$d['id'] ?>" class="fm__action">Voir</a>
              <?php if ($d['isAvailable']): ?>
                &nbsp;·&nbsp;
                <a href="/client/demands/<?= (int)$d['id'] ?>/edit" class="fm__action">Modifier</a>
                &nbsp;·&nbsp;
                <form method="POST" action="/client/demands/<?= (int)$d['id'] ?>/delete"
                      style="display:inline"
                      onsubmit="return confirm('Retirer cette demande ?');">
                  <button type="submit" class="fm__action" style="background:none;border:none;cursor:pointer;color:#b64d4d;">
                    Retirer
                  </button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>

</div>
