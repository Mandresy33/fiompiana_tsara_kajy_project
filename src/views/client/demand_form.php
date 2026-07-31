<?php
// src/views/client/demand_form.php
// Variables : $products, $demand (null si création), $error
$isEdit = !empty($demand);
$action = $isEdit ? "/client/demands/{$demand['id']}/edit" : '/client/demands/new';
?>
<div class="fm">
  <div class="fm__head">
    <div>
      <p class="fm__eyebrow">Espace Client — E-vidy</p>
      <h2 class="fm__pagetitle"><?= $isEdit ? 'Modifier la demande' : 'Nouvelle demande d\'achat' ?></h2>
    </div>
    <a href="/client/demands" class="fm__back">← Retour aux demandes</a>
  </div>

  <div class="fm__panel fm__panel--form" style="background:#fff; padding:2rem; border-radius:12px; box-shadow:0 4px 6px -1px rgba(0,0,0,0.05); border:1px solid #e5e7eb;">
    <?php if ($error): ?>
      <div class="fm__form-error" style="background:#fee2e2; color:#dc2626; padding:0.85rem 1.25rem; border-radius:8px; margin-bottom:1.5rem; border:1px solid #fca5a5; font-weight:500;">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="<?= htmlspecialchars($action) ?>">
      <div class="fm__form-grid">

        <div class="fm__form-field fm__form-field--full" style="margin-bottom:1.5rem;">
          <label class="fm__form-label" style="display:block; font-weight:600; margin-bottom:0.5rem; color:#1f2937;">
            Produit d'élevage recherché <span style="font-size:0.8rem; font-weight:normal; color:#6b7280;">(Catalogue Éleveurs - table farmerproducts)</span>
          </label>
          <select name="product_id" id="productSelect" required class="fm__form-select" style="width:100%; padding:0.75rem; border:1px solid #d1d5db; border-radius:8px; font-size:0.95rem; background-color:#fff;">
            <option value="">— Choisir un produit issu des éleveurs —</option>
            <?php $currentCategory = null; ?>
            <?php foreach ($products as $p): ?>
              <?php if ($currentCategory !== $p['category_name']): ?>
                <?php if ($currentCategory !== null): ?></optgroup><?php endif; ?>
                <?php $currentCategory = $p['category_name']; ?>
                <optgroup label="🏷️ Catégorie : <?= htmlspecialchars($currentCategory) ?>">
              <?php endif; ?>
              <option value="<?= (int)$p['id'] ?>"
                      data-category="<?= htmlspecialchars($p['category_name']) ?>"
                      data-image="<?= htmlspecialchars($p['url_image'] ?? '') ?>"
                      <?= (($demand['product_id'] ?? null) == $p['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($p['name']) ?> (<?= htmlspecialchars($p['category_name']) ?>)
              </option>
            <?php endforeach; ?>
            <?php if ($currentCategory !== null): ?></optgroup><?php endif; ?>
          </select>
        </div>

        <!-- Aperçu du produit sélectionné -->
        <div id="productPreview" style="display:none; grid-column:1 / -1; background:#f9fafb; border:1px solid #e5e7eb; border-radius:8px; padding:1rem; margin-bottom:1.5rem; align-items:center; gap:1rem;">
          <div id="previewImgContainer" style="width:50px; height:50px; background:#e5e7eb; border-radius:8px; display:flex; align-items:center; justify-content:center; overflow:hidden;">
            <span style="font-size:1.5rem;">🌾</span>
          </div>
          <div>
            <h4 id="previewTitle" style="margin:0; font-size:1rem; font-weight:600; color:#111827;"></h4>
            <span id="previewCategory" style="display:inline-block; font-size:0.8rem; background:#dcfce7; color:#15803d; padding:0.15rem 0.5rem; border-radius:9999px; font-weight:500; margin-top:0.25rem;"></span>
          </div>
        </div>

        <div class="fm__form-field">
          <label class="fm__form-label" style="display:block; font-weight:600; margin-bottom:0.5rem; color:#1f2937;">Quantité souhaitée</label>
          <input type="number" name="quantity" step="0.01" min="0.01" required
                 class="fm__form-input"
                 style="width:100%; padding:0.75rem; border:1px solid #d1d5db; border-radius:8px; font-size:0.95rem;"
                 value="<?= htmlspecialchars((string)($demand['quantity'] ?? '')) ?>"
                 placeholder="Ex: 50">
        </div>

        <div class="fm__form-field">
          <label class="fm__form-label" style="display:block; font-weight:600; margin-bottom:0.5rem; color:#1f2937;">Prix proposé par unité (Ar)</label>
          <input type="number" name="unit_price" step="0.01" min="0.01" required
                 class="fm__form-input"
                 style="width:100%; padding:0.75rem; border:1px solid #d1d5db; border-radius:8px; font-size:0.95rem;"
                 value="<?= htmlspecialchars((string)($demand['unit_price'] ?? '')) ?>"
                 placeholder="Ex: 12000">
        </div>

      </div>

      <div class="fm__form-actions" style="margin-top:2rem; display:flex; gap:1rem; justify-content:flex-end;">
        <a href="/client/demands" class="fm__btn-ghost" style="padding:0.75rem 1.5rem; background:#f3f4f6; color:#374151; border-radius:8px; text-decoration:none; font-weight:600;">Annuler</a>
        <button type="submit" class="fm__cta" style="padding:0.75rem 1.5rem; background:#16a34a; color:#fff; border:none; border-radius:8px; font-weight:600; cursor:pointer; box-shadow:0 4px 6px -1px rgba(22,163,74,0.3);"><?= $isEdit ? 'Enregistrer les modifications' : 'Publier la demande' ?></button>
      </div>
    </form>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const select = document.getElementById('productSelect');
  const preview = document.getElementById('productPreview');
  const previewTitle = document.getElementById('previewTitle');
  const previewCategory = document.getElementById('previewCategory');
  const imgContainer = document.getElementById('previewImgContainer');

  function updatePreview() {
    const selected = select.options[select.selectedIndex];
    if (selected && selected.value) {
      previewTitle.textContent = selected.text;
      previewCategory.textContent = selected.dataset.category || '';
      const img = selected.dataset.image;
      if (img) {
        imgContainer.innerHTML = `<img src="${img}" style="width:100%; height:100%; object-fit:cover;">`;
      } else {
        imgContainer.innerHTML = `<span style="font-size:1.5rem;">🌾</span>`;
      }
      preview.style.display = 'flex';
    } else {
      preview.style.display = 'none';
    }
  }

  select.addEventListener('change', updatePreview);
  updatePreview();
});
</script>
