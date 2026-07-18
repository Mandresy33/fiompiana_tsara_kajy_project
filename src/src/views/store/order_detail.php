<?php // src/views/store/order_detail.php ?>

<div class="st">
  <div class="st__head">
    <div>
      <p class="st__eyebrow">Commandes — <?= htmlspecialchars($store['name']) ?></p>
      <h2 class="st__pagetitle">Commande #<?= $order['id'] ?></h2>
    </div>
    <a href="/store/<?= $store['id'] ?>/orders" class="st__back">← Retour</a>
  </div>

  <div class="st__row2">

    <!-- Infos commande -->
    <div class="st__panel">
      <div class="st__panel-head"><span class="st__panel-title">Informations</span></div>
      <div class="st__info-list">
        <div class="st__info-row"><span>Client</span><strong><?= htmlspecialchars($order['client_firstname'] . ' ' . $order['client_name']) ?></strong></div>
        <div class="st__info-row"><span>Email</span><strong><?= htmlspecialchars($order['client_email']) ?></strong></div>
        <div class="st__info-row"><span>Date</span><strong><?= date('d/m/Y H:i', strtotime($order['order_date'])) ?></strong></div>
        <div class="st__info-row"><span>Adresse</span><strong><?= htmlspecialchars($order['delivery_address'] ?? '—') ?></strong></div>
        <div class="st__info-row"><span>Paiement</span><strong><?= htmlspecialchars($order['payment_method'] ?? '—') ?></strong></div>
        <div class="st__info-row">
          <span>Statut</span>
          <span class="st__badge st__badge--<?= $order['paid'] ? 'paid' : 'unpaid' ?>">
            <?= $order['paid'] ? 'Payée' : 'En attente' ?>
          </span>
        </div>
        <div class="st__info-row"><span>Total</span><strong><?= number_format((float)$order['total_amount'], 0, ',', ' ') ?> Ar</strong></div>
      </div>
      <?php if (!$order['paid']): ?>
      <form method="POST" action="/store/<?= $store['id'] ?>/orders/<?= $order['id'] ?>/paid" style="margin-top:1rem">
        <button class="st__cta st__cta--full">✓ Marquer comme payée</button>
      </form>
      <?php endif; ?>
    </div>

    <!-- Lignes de commande -->
    <div class="st__panel">
      <div class="st__panel-head"><span class="st__panel-title">Produits commandés</span></div>
      <table class="st__table">
        <thead><tr><th>Produit</th><th>Qté</th><th>Prix unit.</th><th>Total</th></tr></thead>
        <tbody>
        <?php foreach ($lines as $l): ?>
          <tr>
            <td><?= htmlspecialchars($l['product_name']) ?></td>
            <td><?= (int)$l['quantity'] ?></td>
            <td><?= number_format((float)$l['unit_price'], 0, ',', ' ') ?> Ar</td>
            <td><?= number_format((float)$l['total'], 0, ',', ' ') ?> Ar</td>
          </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr>
            <td colspan="3" style="text-align:right; font-weight:700;">Total</td>
            <td style="font-weight:700;"><?= number_format((float)$order['total_amount'], 0, ',', ' ') ?> Ar</td>
          </tr>
        </tfoot>
      </table>
    </div>

  </div>
</div>