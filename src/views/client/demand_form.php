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
    <a href="/client/demands" class="fm__back">← Retour</a>
  </div>

  <div class="fm__panel fm__panel--form">
    <?php if ($error): ?>
      <div class="fm__form-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="<?= htmlspecialchars($action) ?>">
      <div class="fm__form-grid">

        <div class="fm__form-field fm__form-field--full">
          <label class="fm__form-label">Produit recherché</label>
          <select name="product_id" required class="fm__form-select">
            <option value="">— Choisir un produit —</option>
            <?php $currentCategory = null; ?>
            <?php foreach ($products as $p): ?>
              <?php if ($currentCategory !== $p['category_name']): ?>
                <?php if ($currentCategory !== null): ?></optgroup><?php endif; ?>
                <?php $currentCategory = $p['category_name']; ?>
                <optgroup label="<?= htmlspecialchars($currentCategory) ?>">
              <?php endif; ?>
              <option value="<?= (int)$p['id'] ?>"
                      <?= (($demand['product_id'] ?? null) == $p['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($p['name']) ?>
              </option>
            <?php endforeach; ?>
            <?php if ($currentCategory !== null): ?></optgroup><?php endif; ?>
          </select>
        </div>

        <div class="fm__form-field">
          <label class="fm__form-label">Quantité souhaitée</label>
          <input type="number" name="quantity" step="0.01" min="0.01" required
                 class="fm__form-input"
                 value="<?= htmlspecialchars((string)($demand['quantity'] ?? '')) ?>"
                 placeholder="Ex: 50">
        </div>

        <div class="fm__form-field">
          <label class="fm__form-label">Prix proposé par unité (Ar)</label>
          <input type="number" name="unit_price" step="0.01" min="0.01" required
                 class="fm__form-input"
                 value="<?= htmlspecialchars((string)($demand['unit_price'] ?? '')) ?>"
                 placeholder="Ex: 12000">
        </div>

      </div>

      <div class="fm__form-actions">
        <button type="submit" class="fm__cta"><?= $isEdit ? 'Enregistrer' : 'Publier la demande' ?></button>
        <a href="/client/demands" class="fm__btn-ghost">Annuler</a>
      </div>
    </form>
  </div>
</div>
