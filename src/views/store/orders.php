<?php // src/views/store/orders.php ?>

<div class="st">
  <div class="st__head">
    <div>
      <p class="st__eyebrow"><?= htmlspecialchars($store['name']) ?></p>
      <h2 class="st__pagetitle">Commandes</h2>
    </div>
    <!-- Filtre statut -->
    <div class="st__filter-group">
      <button class="st__filter active" data-filter="all">Toutes</button>
      <button class="st__filter" data-filter="paid">Payées</button>
      <button class="st__filter" data-filter="unpaid">En attente</button>
    </div>
  </div>

  <div class="st__panel st__panel--full">
    <?php if (empty($orders)): ?>
      <p class="st__empty">Aucune commande pour l'instant.</p>
    <?php else: ?>
    <table class="st__table" id="ordersTable">
      <thead>
        <tr>
          <th>#</th><th>Client</th><th>Date</th>
          <th>Lignes</th><th>Total</th>
          <th>Paiement</th><th>Statut</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($orders as $o): ?>
        <tr data-status="<?= $o['paid'] ? 'paid' : 'unpaid' ?>">
          <td class="st__table-id">#<?= $o['id'] ?></td>
          <td><?= htmlspecialchars($o['client_firstname'] . ' ' . $o['client_name']) ?></td>
          <td><?= date('d/m/Y H:i', strtotime($o['order_date'])) ?></td>
          <td><?= (int)$o['nb_lines'] ?></td>
          <td><?= number_format((float)$o['total_amount'], 0, ',', ' ') ?> Ar</td>
          <td><?= htmlspecialchars($o['payment_method'] ?? '—') ?></td>
          <td>
            <span class="st__badge st__badge--<?= $o['paid'] ? 'paid' : 'unpaid' ?>">
              <?= $o['paid'] ? 'Payée' : 'En attente' ?>
            </span>
          </td>
          <td class="st__actions-cell">
            <a href="/store/<?= $store['id'] ?>/orders/<?= $o['id'] ?>"
               class="st__action st__action--edit">Détail</a>
            <?php if (!$o['paid']): ?>
            <form method="POST"
                  action="/store/<?= $store['id'] ?>/orders/<?= $o['id'] ?>/paid"
                  style="display:inline">
              <button class="st__action st__action--pay">✓ Marquer payée</button>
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

<script>
document.querySelectorAll('.st__filter').forEach(btn => {
  btn.addEventListener('click', function() {
    document.querySelectorAll('.st__filter').forEach(b => b.classList.remove('active'));
    this.classList.add('active');
    const f = this.dataset.filter;
    document.querySelectorAll('#ordersTable tbody tr').forEach(tr => {
      tr.style.display = (f === 'all' || tr.dataset.status === f) ? '' : 'none';
    });
  });
});
</script>