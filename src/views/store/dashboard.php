<?php
// src/views/store/dashboard.php
// Variables : $store, $stockStats, $salesStats, $monthly, $topProducts, $recentOrders
?>

<div class="st">

  <!-- ── Titre page ── -->
  <div class="st__head">
    <div>
      <p class="st__eyebrow">Tableau de bord</p>
      <h2 class="st__pagetitle"><?= htmlspecialchars($store['name']) ?></h2>
    </div>
    <a href="/store/<?= $store['id'] ?>/products/new" class="st__cta">
      + Produit
    </a>
  </div>

  <!-- ── KPI Cards ── -->
  <div class="st__kpi">

    <div class="st__kpi-card">
      <div class="st__kpi-icon st__kpi-icon--blue">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 7H4a2 2 0 00-2 2v10a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2z"/><path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16"/></svg>
      </div>
      <div class="st__kpi-body">
        <span class="st__kpi-label">Produits</span>
        <span class="st__kpi-value"><?= (int)$stockStats['total_products'] ?></span>
      </div>
    </div>

    <div class="st__kpi-card">
      <div class="st__kpi-icon st__kpi-icon--green">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
      </div>
      <div class="st__kpi-body">
        <span class="st__kpi-label">Stock total</span>
        <span class="st__kpi-value"><?= number_format((int)$stockStats['total_stock']) ?></span>
      </div>
    </div>

    <div class="st__kpi-card">
      <div class="st__kpi-icon st__kpi-icon--rose">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
      </div>
      <div class="st__kpi-body">
        <span class="st__kpi-label">Valeur stock</span>
        <span class="st__kpi-value"><?= number_format((float)$stockStats['stock_value'], 0, ',', ' ') ?> Ar</span>
      </div>
    </div>

    <div class="st__kpi-card <?= (int)$stockStats['out_of_stock'] > 0 ? 'st__kpi-card--alert' : '' ?>">
      <div class="st__kpi-icon st__kpi-icon--amber">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
      </div>
      <div class="st__kpi-body">
        <span class="st__kpi-label">Ruptures</span>
        <span class="st__kpi-value"><?= (int)$stockStats['out_of_stock'] ?></span>
      </div>
    </div>

    <div class="st__kpi-card">
      <div class="st__kpi-icon st__kpi-icon--purple">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 2 3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
      </div>
      <div class="st__kpi-body">
        <span class="st__kpi-label">Commandes</span>
        <span class="st__kpi-value"><?= (int)$salesStats['total_orders'] ?></span>
      </div>
    </div>

    <div class="st__kpi-card">
      <div class="st__kpi-icon st__kpi-icon--teal">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
      </div>
      <div class="st__kpi-body">
        <span class="st__kpi-label">Clients</span>
        <span class="st__kpi-value"><?= (int)$salesStats['total_clients'] ?></span>
      </div>
    </div>

    <div class="st__kpi-card">
      <div class="st__kpi-icon st__kpi-icon--green">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>
      </div>
      <div class="st__kpi-body">
        <span class="st__kpi-label">Revenus totaux</span>
        <span class="st__kpi-value"><?= number_format((float)$salesStats['total_revenue'], 0, ',', ' ') ?> Ar</span>
      </div>
    </div>

    <div class="st__kpi-card">
      <div class="st__kpi-icon st__kpi-icon--blue">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
      </div>
      <div class="st__kpi-body">
        <span class="st__kpi-label">Panier moyen</span>
        <span class="st__kpi-value"><?= number_format((float)$salesStats['avg_order'], 0, ',', ' ') ?> Ar</span>
      </div>
    </div>

  </div>

  <!-- ── Graphique + Top produits ── -->
  <div class="st__row2">

    <!-- Graphique revenus mensuels -->
    <div class="st__panel st__panel--chart">
      <div class="st__panel-head">
        <span class="st__panel-title">Revenus mensuels</span>
        <span class="st__panel-sub">6 derniers mois</span>
      </div>
      <div class="st__chart-wrap">
        <canvas id="revenueChart"></canvas>
      </div>
    </div>

    <!-- Top produits -->
    <div class="st__panel st__panel--top">
      <div class="st__panel-head">
        <span class="st__panel-title">Top produits</span>
      </div>
      <?php if (empty($topProducts)): ?>
        <p class="st__empty">Aucune vente pour l'instant.</p>
      <?php else: ?>
        <?php
        $maxQty = max(array_column($topProducts, 'total_qty')) ?: 1;
        foreach ($topProducts as $i => $tp):
        $pct = round(($tp['total_qty'] / $maxQty) * 100);
        ?>
        <div class="st__top-item">
          <div class="st__top-meta">
            <span class="st__top-rank"><?= $i + 1 ?></span>
            <span class="st__top-name"><?= htmlspecialchars($tp['name']) ?></span>
            <span class="st__top-qty"><?= (int)$tp['total_qty'] ?> vendus</span>
          </div>
          <div class="st__top-bar-wrap">
            <div class="st__top-bar" style="width:<?= $pct ?>%"></div>
          </div>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

  </div>

  <!-- ── Commandes récentes ── -->
  <div class="st__panel st__panel--full">
    <div class="st__panel-head">
      <span class="st__panel-title">Commandes récentes</span>
      <a href="/store/<?= $store['id'] ?>/orders" class="st__panel-link">Voir tout →</a>
    </div>
    <?php if (empty($recentOrders)): ?>
      <p class="st__empty">Aucune commande.</p>
    <?php else: ?>
    <table class="st__table">
      <thead>
        <tr>
          <th>#</th><th>Client</th><th>Date</th>
          <th>Total</th><th>Statut</th><th></th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($recentOrders as $o): ?>
        <tr>
          <td class="st__table-id">#<?= $o['id'] ?></td>
          <td><?= htmlspecialchars($o['client_firstname'] . ' ' . $o['client_name']) ?></td>
          <td><?= date('d/m/Y', strtotime($o['order_date'])) ?></td>
          <td><?= number_format((float)$o['total_amount'], 0, ',', ' ') ?> Ar</td>
          <td>
            <span class="st__badge st__badge--<?= $o['paid'] ? 'paid' : 'unpaid' ?>">
              <?= $o['paid'] ? 'Payée' : 'En attente' ?>
            </span>
          </td>
          <td>
            <a href="/store/<?= $store['id'] ?>/orders/<?= $o['id'] ?>" class="st__action">Voir</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
const monthly = <?= json_encode($monthly) ?>;
const labels  = monthly.map(m => m.month);
const data    = monthly.map(m => parseFloat(m.revenue));

const ctx = document.getElementById('revenueChart');
if (ctx) {
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels,
      datasets: [{
        label: 'Revenus (Ar)',
        data,
        backgroundColor: 'rgba(196,122,106,0.55)',
        borderColor:     '#C47A6A',
        borderWidth: 2,
        borderRadius: 6,
        hoverBackgroundColor: 'rgba(196,122,106,0.8)',
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: {
        x: {
          grid: { color: 'rgba(255,255,255,0.05)' },
          ticks: { color: 'rgba(237,232,227,0.6)', font: { size: 11 } }
        },
        y: {
          grid: { color: 'rgba(255,255,255,0.05)' },
          ticks: {
            color: 'rgba(237,232,227,0.6)',
            font: { size: 11 },
            callback: v => v.toLocaleString() + ' Ar'
          }
        }
      }
    }
  });
}
</script>