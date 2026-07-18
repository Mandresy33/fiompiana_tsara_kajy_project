<?php
// src/views/farmer/dashboard.php
// Variables : $project, $indicators, $latest, $cumulative, $statusLabels
?>
<div class="fm">

  <div class="fm__head">
    <div>
      <p class="fm__eyebrow">Tableau de bord financier</p>
      <h2 class="fm__pagetitle"><?= htmlspecialchars($project['name']) ?></h2>
    </div>
    <div class="fm__head-actions">
      <span class="fm__badge fm__badge--<?= $project['status'] ?>">
        <?= htmlspecialchars($statusLabels[$project['status']] ?? $project['status']) ?>
      </span>
      <a href="/farmer/projects/<?= $project['id'] ?>/export" class="fm__btn-ghost">Exporter (CSV)</a>
    </div>
  </div>

  <?php if (empty($indicators)): ?>
    <p class="fm__empty">Aucun indicateur pour l'instant.</p>
  <?php else: ?>

  <!-- KPI réel vs prévisionnel -->
  <div class="fm__kpi">
    <div class="fm__kpi-card">
      <span class="fm__kpi-label">Coût réel cumulé</span>
      <span class="fm__kpi-value"><?= number_format((float)$latest['real_total_cost'], 0, ',', ' ') ?> Ar</span>
      <span class="fm__kpi-sub">Budget initial : <?= number_format((float)$project['inital_budget'], 0, ',', ' ') ?> Ar</span>
    </div>
    <div class="fm__kpi-card">
      <span class="fm__kpi-label">Coût par animal</span>
      <span class="fm__kpi-value"><?= number_format((float)$latest['costPerAnimal'], 0, ',', ' ') ?> Ar</span>
    </div>
    <div class="fm__kpi-card">
      <span class="fm__kpi-label">Prix de vente recommandé</span>
      <span class="fm__kpi-value"><?= number_format((float)$latest['salePriceRec'], 0, ',', ' ') ?> Ar</span>
    </div>
    <div class="fm__kpi-card <?= (float)$latest['estimatedProfit'] < 0 ? 'fm__kpi-card--alert' : '' ?>">
      <span class="fm__kpi-label">Profit estimé</span>
      <span class="fm__kpi-value"><?= number_format((float)$latest['estimatedProfit'], 0, ',', ' ') ?> Ar</span>
    </div>
    <div class="fm__kpi-card">
      <span class="fm__kpi-label">Animaux vivants</span>
      <span class="fm__kpi-value"><?= (int)$latest['num_animal_alive'] ?></span>
    </div>
    <div class="fm__kpi-card">
      <span class="fm__kpi-label">Mortalité cumulée</span>
      <span class="fm__kpi-value"><?= (int)$cumulative['total_mortality'] ?></span>
    </div>
  </div>

  <!-- Courbe financière -->
  <div class="fm__panel fm__panel--full">
    <div class="fm__panel-head">
      <span class="fm__panel-title">Évolution du coût réel vs budget initial</span>
    </div>
    <div class="fm__chart-wrap">
      <canvas id="financeChart"></canvas>
    </div>
  </div>

  <!-- Historique des mesures -->
  <div class="fm__panel fm__panel--full">
    <div class="fm__panel-head">
      <span class="fm__panel-title">Historique des indicateurs</span>
    </div>
    <table class="fm__table">
      <thead>
        <tr><th>Date</th><th>Coût réel</th><th>Coût / animal</th><th>Profit estimé</th><th>Animaux vivants</th></tr>
      </thead>
      <tbody>
        <?php foreach (array_reverse($indicators) as $ind): ?>
          <tr>
            <td><?= date('d/m/Y', strtotime($ind['calcul_date'])) ?></td>
            <td><?= number_format((float)$ind['real_total_cost'], 0, ',', ' ') ?> Ar</td>
            <td><?= number_format((float)$ind['costPerAnimal'], 0, ',', ' ') ?> Ar</td>
            <td><?= number_format((float)$ind['estimatedProfit'], 0, ',', ' ') ?> Ar</td>
            <td><?= (int)$ind['num_animal_alive'] ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <?php endif; ?>

  <!-- Actions sur le projet -->
  <div class="fm__form-actions">
    <a href="/farmer/projects/<?= $project['id'] ?>/monitoring" class="fm__cta">Suivi journalier →</a>
    <?php if ($project['status'] === 'active'): ?>
      <a href="/farmer/projects/<?= $project['id'] ?>/cancel" class="fm__btn-ghost">Annuler le projet</a>
    <?php endif; ?>
  </div>

</div>

<?php if (!empty($indicators)): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
const indicators = <?= json_encode(array_map(fn($i) => [
    'date'   => date('d/m', strtotime($i['calcul_date'])),
    'real'   => (float)$i['real_total_cost'],
], $indicators)) ?>;
const budget = <?= (float)$project['inital_budget'] ?>;

const labels   = indicators.map(i => i.date);
const realData = indicators.map(i => i.real);
const budgetLine = indicators.map(() => budget);

const ctx = document.getElementById('financeChart');
if (ctx) {
  new Chart(ctx, {
    type: 'line',
    data: {
      labels,
      datasets: [
        {
          label: 'Coût réel cumulé (Ar)',
          data: realData,
          borderColor: '#C47A6A',
          backgroundColor: 'rgba(196,122,106,0.15)',
          fill: true,
          tension: 0.3,
        },
        {
          label: 'Budget initial (Ar)',
          data: budgetLine,
          borderColor: '#5B8266',
          borderDash: [6, 4],
          pointRadius: 0,
          fill: false,
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: true, labels: { color: 'rgba(237,232,227,0.8)' } } },
      scales: {
        x: { ticks: { color: 'rgba(237,232,227,0.6)', font: { size: 11 } } },
        y: { ticks: { color: 'rgba(237,232,227,0.6)', font: { size: 11 }, callback: v => v.toLocaleString() + ' Ar' } }
      }
    }
  });
}
</script>
<?php endif; ?>
