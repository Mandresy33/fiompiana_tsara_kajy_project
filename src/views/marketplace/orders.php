<div class="market-orders">
  <header class="market-orders__header">
    <div>
      <span class="market-pill">Historique</span>
      <h1>Mes commandes</h1>
      <p>Suivez vos achats et gardez un œil sur l’état de chaque commande.</p>
    </div>
    <a href="/marketplace" class="market-btn market-btn--ghost">Retour aux magasins</a>
  </header>

  <?php if (empty($orders)): ?>
    <div class="market-empty" role="status">Vous n'avez aucune commande pour le moment.</div>
  <?php else: ?>
    <div class="market-orders__grid">
      <?php foreach ($orders as $o): ?>
        <article class="market-order-card">
          <div class="market-order-card__head">
            <div>
              <p class="market-order-card__number">Commande #<?= (int)$o['id'] ?></p>
              <h3><?= htmlspecialchars($o['store_name']) ?></h3>
            </div>
            <span class="market-order-badge <?= !empty($o['paid']) ? 'market-order-badge--paid' : 'market-order-badge--pending' ?>">
              <?= !empty($o['paid']) ? 'Payée' : 'En attente' ?>
            </span>
          </div>
          <div class="market-order-card__meta">
            <div>
              <span>Date</span>
              <strong><?= htmlspecialchars(date('d/m/Y H:i', strtotime($o['order_date'] ?? ''))) ?></strong>
            </div>
            <div>
              <span>Lignes</span>
              <strong><?= (int)($o['nb_lines'] ?? 0) ?></strong>
            </div>
            <div>
              <span>Montant</span>
              <strong><?= number_format((float)($o['computed_total'] ?? $o['total_amount'] ?? 0), 0, ',', ' ') ?> Ar</strong>
            </div>
          </div>
          <div class="market-order-card__footer">
            <span class="market-order-card__hint">Commande validée depuis votre espace marketplace</span>
            <a href="/marketplace/orders/<?= (int)$o['id'] ?>" class="market-btn market-btn--ghost">Voir détails</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
