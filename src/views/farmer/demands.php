<?php
// src/views/farmer/demands.php
// Variables : $matching, $demands, $categories, $currentCategory
$matchingIds = array_column($matching, 'id');
?>
<div class="fm">

  <div class="fm__head">
    <div>
      <p class="fm__eyebrow">Espace Éleveur</p>
      <h2 class="fm__pagetitle">Demandes clients (E-vidy)</h2>
    </div>
  </div>

  <?php if (!empty($matching)): ?>
    <div class="fm__panel fm__panel--full">
      <p class="fm__table-name" style="margin-bottom:.75rem;">
        Correspondant à vos spécialités
      </p>
      <table class="fm__table">
        <thead>
          <tr><th>Produit</th><th>Catégorie</th><th>Quantité</th><th>Prix proposé</th><th>Client</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($matching as $d): ?>
          <tr>
            <td class="fm__table-name"><?= htmlspecialchars($d['product_name']) ?></td>
            <td><?= htmlspecialchars($d['category_name']) ?></td>
            <td><?= (float)$d['quantity'] ?></td>
            <td><?= number_format((float)$d['unit_price'], 0, ',', ' ') ?> Ar</td>
            <td><?= htmlspecialchars($d['firstname'] . ' ' . $d['name']) ?> — <?= htmlspecialchars($d['localisation'] ?? '—') ?></td>
            <td>
              <form method="POST" action="/farmer/demands/<?= (int)$d['id'] ?>/accept"
                    onsubmit="return confirm('Prendre en charge cette demande ? Contactez le client pour finaliser.');">
                <button type="submit" class="fm__action" style="background:none;border:none;cursor:pointer;">
                  Prendre en charge
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>

  <div class="fm__kpi">
    <a href="/farmer/demands" class="fm__kpi-card <?= !$currentCategory ? 'fm__kpi-card--active' : '' ?>">
      <span class="fm__kpi-label">Toutes les catégories</span>
    </a>
    <?php foreach ($categories as $c): ?>
      <a href="/farmer/demands?category=<?= (int)$c['id'] ?>"
         class="fm__kpi-card <?= $currentCategory == $c['id'] ? 'fm__kpi-card--active' : '' ?>">
        <span class="fm__kpi-label"><?= htmlspecialchars($c['name']) ?></span>
      </a>
    <?php endforeach; ?>
  </div>

  <div class="fm__panel fm__panel--full">
    <?php if (empty($demands)): ?>
      <p class="fm__empty">Aucune demande ouverte pour l'instant.</p>
    <?php else: ?>
      <table class="fm__table">
        <thead>
          <tr><th>Produit</th><th>Catégorie</th><th>Quantité</th><th>Prix proposé</th><th>Client</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($demands as $d): ?>
          <?php if (in_array($d['id'], $matchingIds, true)) continue; // déjà affichée ci-dessus ?>
          <tr>
            <td class="fm__table-name"><?= htmlspecialchars($d['product_name']) ?></td>
            <td><?= htmlspecialchars($d['category_name']) ?></td>
            <td><?= (float)$d['quantity'] ?></td>
            <td><?= number_format((float)$d['unit_price'], 0, ',', ' ') ?> Ar</td>
            <td><?= htmlspecialchars($d['firstname'] . ' ' . $d['name']) ?> — <?= htmlspecialchars($d['localisation'] ?? '—') ?></td>
            <td>
              <form method="POST" action="/farmer/demands/<?= (int)$d['id'] ?>/accept"
                    onsubmit="return confirm('Prendre en charge cette demande ? Contactez le client pour finaliser.');">
                <button type="submit" class="fm__action" style="background:none;border:none;cursor:pointer;">
                  Prendre en charge
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>

</div>
