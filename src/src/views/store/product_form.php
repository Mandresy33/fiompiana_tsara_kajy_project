<?php // src/views/store/product_form.php
// $product = null → création, array → édition
$isEdit = $product !== null;
?>

<div class="st">
  <div class="st__head">
    <div>
      <p class="st__eyebrow">Produits — <?= htmlspecialchars($store['name']) ?></p>
      <h2 class="st__pagetitle"><?= $isEdit ? 'Modifier' : 'Ajouter un produit' ?></h2>
    </div>
    <a href="/store/<?= $store['id'] ?>/products" class="st__back">← Retour</a>
  </div>

  <div class="st__panel st__panel--form">
    <?php if ($error): ?>
      <div class="st__form-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST"
          action="/store/<?= $store['id'] ?>/products<?= $isEdit ? '/' . $product['product_id'] . '/edit' : '/new' ?>">

      <div class="st__form-grid">

        <?php if (!$isEdit): ?>
        <!-- Mode création: Choix entre sélection et création -->
        <div class="st__form-field st__form-field--full">
          <label class="st__form-label">Produit</label>
          <div style="display: flex; gap: 1rem; margin-bottom: 1rem;">
            <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
              <input type="radio" name="product_mode" value="select" checked onchange="toggleProductMode()">
              Sélectionner du catalogue
            </label>
            <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
              <input type="radio" name="product_mode" value="create" onchange="toggleProductMode()">
              Créer un nouveau produit
            </label>
          </div>
        </div>

        <!-- Sélection du catalogue -->
        <div class="st__form-field" id="selectMode">
          <label class="st__form-label">Produit du catalogue</label>
          <select name="product_id" id="productSelect" class="st__form-select">
            <option value="">— Choisir un produit —</option>
            <?php
            $lastCat = '';
            foreach ($catalog as $p):
              if ($p['category_name'] !== $lastCat):
                if ($lastCat !== '') echo '</optgroup>';
                echo '<optgroup label="' . htmlspecialchars($p['category_name']) . '">';
                $lastCat = $p['category_name'];
              endif;
            ?>
              <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?></option>
            <?php endforeach; if ($lastCat) echo '</optgroup>'; ?>
          </select>
        </div>

        <!-- Création d'un nouveau produit -->
        <div class="st__form-field" id="createMode" style="display: none;">
          <label class="st__form-label">Nom du produit</label>
          <input type="text" name="product_name" id="productName" class="st__form-input"
                 placeholder="Ex: Riz blanc">
        </div>

        <div class="st__form-field" id="categoryField" style="display: none;">
          <label class="st__form-label">Catégorie</label>
          <select name="category_id" class="st__form-select">
            <?php foreach ($categories as $cat): ?>
              <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <?php else: ?>
        <!-- Mode édition: Affichage simplifié -->
        <div class="st__form-field">
          <label class="st__form-label">Produit du catalogue</label>
          <input type="text" class="st__form-input" value="<?= htmlspecialchars($product['name']) ?>" disabled>
          <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">
        </div>
        <?php endif; ?>

        <div class="st__form-field">
          <label class="st__form-label">Prix unitaire (Ar)</label>
          <input type="number" name="unit_price" step="0.01" min="0" required
                 class="st__form-input"
                 value="<?= htmlspecialchars($product['unit_price'] ?? '') ?>"
                 placeholder="Ex: 5000">
        </div>

        <div class="st__form-field">
          <label class="st__form-label">Quantité en stock</label>
          <input type="number" name="quantity" min="0" required
                 class="st__form-input"
                 value="<?= htmlspecialchars($product['quantity'] ?? '0') ?>">
        </div>

        <div class="st__form-field">
          <label class="st__form-label">Unité de vente</label>
          <input type="number" name="unity" min="1"
                 class="st__form-input"
                 value="<?= htmlspecialchars($product['unity'] ?? '1') ?>"
                 placeholder="Ex: 1">
        </div>

        <div class="st__form-field st__form-field--full">
          <label class="st__form-label">Description</label>
          <textarea name="description" class="st__form-textarea" rows="3"
                    placeholder="Description du produit dans ce magasin..."><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
        </div>

      </div>

      <div class="st__form-actions">
        <button type="submit" class="st__cta">
          <?= $isEdit ? 'Enregistrer' : 'Ajouter au magasin' ?>
        </button>
        <a href="/store/<?= $store['id'] ?>/products" class="st__btn-ghost">Annuler</a>
      </div>

    </form>
  </div>
</div>

<?php if (!$isEdit): ?>
<script>
function toggleProductMode() {
  const mode = document.querySelector('input[name="product_mode"]:checked').value;
  const selectMode = document.getElementById('selectMode');
  const createMode = document.getElementById('createMode');
  const categoryField = document.getElementById('categoryField');
  const productSelect = document.getElementById('productSelect');
  const productName = document.getElementById('productName');

  if (mode === 'select') {
    selectMode.style.display = 'block';
    createMode.style.display = 'none';
    categoryField.style.display = 'none';
    productSelect.required = true;
    productName.required = false;
  } else {
    selectMode.style.display = 'none';
    createMode.style.display = 'block';
    categoryField.style.display = 'block';
    productSelect.required = false;
    productName.required = true;
  }
}
</script>
<?php endif; ?>