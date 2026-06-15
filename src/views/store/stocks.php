<?php // src/views/store/stocks.php ?>

<div class="st">
  <div class="st__head">
    <div>
      <p class="st__eyebrow"><?= htmlspecialchars($store['name']) ?></p>
      <h2 class="st__pagetitle">Gestion des stocks</h2>
    </div>
  </div>

  <div class="st__panel st__panel--full">
    <?php if (empty($products)): ?>
      <p class="st__empty">Aucun produit.</p>
    <?php else: ?>
    <table class="st__table">
      <thead>
        <tr><th>Produit</th><th>Catégorie</th><th>Prix unit.</th><th>Stock actuel</th><th>Statut</th><th>Ajuster</th></tr>
      </thead>
      <tbody>
      <?php foreach ($products as $p):
        $qty   = (int)$p['quantity'];
        $badge = $qty === 0 ? 'empty' : ($qty < 10 ? 'low' : 'ok');
        $label = $qty === 0 ? 'Rupture' : ($qty < 10 ? 'Faible' : 'OK');
      ?>
        <tr>
          <td><?= htmlspecialchars($p['name']) ?></td>
          <td><?= htmlspecialchars($p['category_name']) ?></td>
          <td><?= number_format((float)$p['unit_price'], 0, ',', ' ') ?> Ar</td>
          <td><strong><?= $qty ?></strong></td>
          <td><span class="st__badge st__badge--<?= $badge ?>"><?= $label ?></span></td>
          <td>
            <form method="POST"
                  action="/store/<?= $store['id'] ?>/stocks/<?= $p['product_id'] ?>"
                  class="st__stock-form">
              <input type="number" name="quantity" value="<?= $qty ?>"
                     min="0" class="st__stock-input">
              <button class="st__cta st__cta--sm">Màj</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
</div>