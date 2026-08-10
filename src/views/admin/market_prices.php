<?php // src/views/admin/market_prices.php ?>

<div class="fm">
  <div class="admin-page__head">
    <div>
      <p class="admin-page__eyebrow">Espace Administration</p>
      <h2 class="admin-page__title">Prix de référence marché (simulations)</h2>
    </div>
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

  <p style="color:var(--admin-text-muted); font-size:0.9rem; max-width:760px; margin:-0.5rem 0 1.5rem;">
    Ces valeurs alimentent le calcul de simulation des projets d'élevage (nombre d'animaux optimal, coût total,
    bénéfice estimé, faisabilité). La ligne « Valeur par défaut » s'applique à tout type d'élevage sans prix
    dédié ci-dessous.
  </p>

  <div class="admin-panel">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Type d'élevage</th>
          <th>Coût aliment (Ar / kg)</th>
          <th>Coût acquisition (Ar / animal)</th>
          <th>Prix de vente (Ar / kg)</th>
          <th>Dernière mise à jour</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($prices as $p): $fid = 'mrp-' . (int)$p['id']; ?>
          <tr>
            <td>
              <?php if ($p['livestock_type_id'] === null): ?>
                <span class="admin-badge admin-badge--info">Valeur par défaut</span>
              <?php else: ?>
                <strong><?= htmlspecialchars($p['livestock_type_name'] ?? '—') ?></strong>
              <?php endif; ?>
            </td>
            <td><input type="number" step="0.01" min="0.01" name="food_price_per_kg" form="<?= $fid ?>" class="admin-form-input" style="max-width:130px;" value="<?= htmlspecialchars((string)$p['food_price_per_kg']) ?>" required></td>
            <td><input type="number" step="0.01" min="0.01" name="acquisition_cost" form="<?= $fid ?>" class="admin-form-input" style="max-width:130px;" value="<?= htmlspecialchars((string)$p['acquisition_cost']) ?>" required></td>
            <td><input type="number" step="0.01" min="0.01" name="sale_price_per_kg" form="<?= $fid ?>" class="admin-form-input" style="max-width:130px;" value="<?= htmlspecialchars((string)$p['sale_price_per_kg']) ?>" required></td>
            <td style="color:var(--admin-text-muted); font-size:0.82rem;">
              <?= !empty($p['updated_at']) ? htmlspecialchars(date('d/m/Y H:i', strtotime($p['updated_at']))) : '—' ?>
            </td>
            <td>
              <form id="<?= $fid ?>" method="POST" action="/admin/market-prices/<?= (int)$p['id'] ?>/edit" style="display:inline;"></form>
              <button type="submit" form="<?= $fid ?>" class="admin-btn admin-btn--primary">Enregistrer</button>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
