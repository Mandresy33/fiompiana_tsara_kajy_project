<?php // src/views/store/products.php ?>

<div class="st">
  <div class="st__head">
    <div>
      <p class="st__eyebrow">Magasin — <?= htmlspecialchars($store['name']) ?></p>
      <h2 class="st__pagetitle">Produits</h2>
    </div>
    <a href="/store/<?= $store['id'] ?>/products/new" class="st__cta">+ Ajouter</a>
  </div>

  <!-- Recherche -->
  <div class="st__searchbar">
    <input type="text" id="prodSearch" placeholder="Hitady produit..." class="st__search-input">
  </div>

  <?php if (empty($products)): ?>
    <div class="st__panel st__panel--full">
      <p class="st__empty">Aucun produit dans ce magasin.<br>
        <a href="/store/<?= $store['id'] ?>/products/new" class="st__link">Ajouter le premier →</a>
      </p>
    </div>
  <?php else: ?>
  <div class="st__panel st__panel--full">
    <table class="st__table" id="prodTable">
      <thead>
        <tr>
          <th>Produit</th>
          <th>Catégorie</th>
          <th>Prix unitaire</th>
          <th>Unité</th>
          <th>Stock</th>
          <th>Valeur</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($products as $p):
        $qty = (int)$p['quantity'];
        $badge = $qty === 0 ? 'empty' : ($qty < 10 ? 'low' : 'ok');
        $label = $qty === 0 ? 'Rupture' : ($qty < 10 ? 'Faible' : 'OK');
        $val   = $qty * (float)$p['unit_price'];
      ?>
        <tr data-name="<?= strtolower(htmlspecialchars($p['name'])) ?>">
          <td>
            <div class="st__prod-name">
              <?php if ($p['url_image']): ?>
                <img src="<?= htmlspecialchars($p['url_image']) ?>" alt="" class="st__prod-thumb">
              <?php else: ?>
                <div class="st__prod-nopic">?</div>
              <?php endif; ?>
              <?= htmlspecialchars($p['name']) ?>
            </div>
          </td>
          <td><?= htmlspecialchars($p['category_name']) ?></td>
          <td><?= number_format((float)$p['unit_price'], 0, ',', ' ') ?> Ar</td>
          <td><?= (int)$p['unity'] ?></td>
          <td>
            <span class="st__badge st__badge--<?= $badge ?>">
              <?= $qty ?> — <?= $label ?>
            </span>
          </td>
          <td><?= number_format($val, 0, ',', ' ') ?> Ar</td>
          <td class="st__actions-cell">
            <a href="/store/<?= $store['id'] ?>/products/<?= $p['product_id'] ?>/edit"
               class="st__action st__action--edit">Modifier</a>
            <form method="POST"
                  action="/store/<?= $store['id'] ?>/products/<?= $p['product_id'] ?>/delete"
                  onsubmit="return confirm('Supprimer ce produit du magasin ?')">
              <button class="st__action st__action--delete">Supprimer</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

<script>
document.getElementById('prodSearch').addEventListener('input', function(){
  const q = this.value.toLowerCase();
  document.querySelectorAll('#prodTable tbody tr').forEach(tr => {
    tr.style.display = tr.dataset.name.includes(q) ? '' : 'none';
  });
});
</script>