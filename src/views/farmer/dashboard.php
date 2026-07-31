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
      <span class="fm__badge fm__badge--<?= $project_status ?>">
        <?= htmlspecialchars($statusLabels[$project_status] ?? $project_status) ?>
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

  <!-- Budget consommé -->
  <div class="fm__panel fm__panel--full">
    <div class="fm__panel-head">
      <span class="fm__panel-title">Budget consommé</span>
    </div>
    <div class="fm__budget-bar">
      <div class="fm__budget-bar-track">
        <div class="fm__budget-bar-fill <?= $budgetRatio > 100 ? 'fm__budget-bar-fill--over' : '' ?>"
             style="width: <?= min(100, $budgetRatio) ?>%;"></div>
      </div>
      <span class="fm__budget-bar-label"><?= $budgetRatio ?>%</span>
    </div>
    <p class="fm__chart-caption">
      <?= number_format($budgetConsumed, 0, ',', ' ') ?> Ar dépensés sur
      <?= number_format($budgetInitial, 0, ',', ' ') ?> Ar prévus au départ.
      <?php if ($budgetRatio > 100): ?>
        Le budget initial est dépassé — surveillez les prochaines dépenses de près.
      <?php elseif ($budgetRatio >= 80): ?>
        Le budget est bientôt épuisé, il reste peu de marge avant la vente.
      <?php else: ?>
        La consommation du budget reste sous contrôle pour l'instant.
      <?php endif; ?>
    </p>
  </div>

  <!-- Courbe financière -->
  <div class="fm__panel fm__panel--full">
    <div class="fm__panel-head">
      <span class="fm__panel-title">Évolution du coût réel vs budget initial</span>
    </div>
    <div class="fm__chart-wrap">
      <canvas id="financeChart"></canvas>
    </div>
    <p class="fm__chart-caption">
      La courbe orange montre comment le coût réel s'accumule au fil des jours de suivi ;
      la ligne verte en pointillés est votre budget initial. Si la courbe orange dépasse
      la ligne verte, le projet coûte plus cher que prévu.
    </p>
  </div>

  <div class="fm__panel fm__panel--full">
    <div class="fm__panel-head">
      <span class="fm__panel-title">Performance et vivabilité</span>
    </div>
    <div class="fm__chart-wrap">
      <canvas id="performanceChart"></canvas>
    </div>
    <p class="fm__chart-caption">
      La courbe orange suit le profit estimé à chaque recalcul ; la courbe bleue suit le
      nombre d'animaux encore vivants. Un profit qui baisse en même temps que les animaux
      vivants signale souvent un problème de mortalité ou de coût d'alimentation.
    </p>
  </div>

  <div class="fm__panel fm__panel--full">
    <div class="fm__panel-head">
      <span class="fm__panel-title">Mortalité journalière</span>
    </div>
    <div class="fm__chart-wrap">
      <canvas id="mortalityChart"></canvas>
    </div>
    <p class="fm__chart-caption">
      Chaque barre représente le nombre d'animaux perdus lors d'une saisie de suivi
      journalier. Des barres qui grandissent d'un coup peuvent indiquer un problème
      sanitaire à vérifier rapidement (voir les alertes du projet).
    </p>
  </div>

  <div class="fm__panel fm__panel--full">
    <div class="fm__panel-head">
      <span class="fm__panel-title">Répartition des dépenses</span>
    </div>
    <div class="fm__chart-grid">
      <div class="fm__chart-wrap fm__chart-wrap--donut">
        <canvas id="expenseChart"></canvas>
      </div>
      <div class="fm__chart-legend">
        <?php foreach ($expenseBreakdown as $index => $item): ?>
          <div class="fm__legend-item">
            <span class="fm__legend-swatch" style="background: <?= $index === 0 ? '#C47A6A' : ($index === 1 ? '#6C9BD1' : '#5B8266') ?>;"></span>
            <span><?= htmlspecialchars($item['label']) ?></span>
            <strong><?= number_format((float)$item['value'], 0, ',', ' ') ?> Ar</strong>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <p class="fm__chart-caption">
      Ce donut compare trois grands postes de dépense estimés : l'alimentation des animaux,
      les dépenses additionnelles saisies au suivi journalier, et le coût d'acquisition
      initial des animaux. La plus grande part indique où se concentre votre budget.
    </p>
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
    <?php if ($project_status === \App\Core\Enums::STATUS_NOT_STARTED): ?>
      <a href="/farmer/projects/<?= $project['id'] ?>/simulation" class="fm__cta">Démarrer le projet →</a>
    <?php elseif ($project_status === \App\Core\Enums::STATUS_SUSPENDED): ?>
      <form method="POST" action="/farmer/projects/<?= $project['id'] ?>/resume">
        <button type="submit" class="fm__cta">Reprendre le projet</button>
      </form>
    <?php else: ?>
      <a href="/farmer/projects/<?= $project['id'] ?>/monitoring" class="fm__cta">Suivi journalier →</a>
    <?php endif; ?>
    <?php if ($project_status === \App\Core\Enums::STATUS_IN_PROGRESS): ?>
      <a href="/farmer/projects/<?= $project['id'] ?>/cancel" class="fm__btn-ghost">Annuler le projet</a>
    <?php endif; ?>
  </div>
</div>

<style>
.fm__chart-caption{
    margin: .75rem 0 0;
    font-size: .85rem;
    line-height: 1.5;
    color: rgba(237,232,227,0.65);
}
.fm__budget-bar{ display: flex; align-items: center; gap: .9rem; }
.fm__budget-bar-track{
    flex: 1;
    height: 14px;
    border-radius: 999px;
    background: rgba(237,232,227,0.12);
    overflow: hidden;
}
.fm__budget-bar-fill{
    height: 100%;
    border-radius: 999px;
    background: linear-gradient(90deg, #5B8266, #6C9BD1);
    transition: width .3s ease;
}
.fm__budget-bar-fill--over{ background: linear-gradient(90deg, #C47A6A, #b64d4d); }
.fm__budget-bar-label{ font-weight: 700; font-size: .95rem; min-width: 3.5ch; text-align: right; }
</style>

<?php if (!empty($indicators)): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
const financeData = <?= json_encode($chartFinance) ?>;
const performanceData = <?= json_encode($chartPerformance) ?>;
const expenseData = <?= json_encode(array_map(static fn($item) => (float)$item['value'], $expenseBreakdown)) ?>;
const expenseLabels = <?= json_encode(array_map(static fn($item) => $item['label'], $expenseBreakdown)) ?>;
const budget = <?= (float)$project['inital_budget'] ?>;

const financeLabels = financeData.map(i => i.date);
const realData = financeData.map(i => i.real);
const budgetLine = financeData.map(() => budget);

const financeCtx = document.getElementById('financeChart');
if (financeCtx) {
  new Chart(financeCtx, {
    type: 'line',
    data: {
      labels: financeLabels,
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

const performanceCtx = document.getElementById('performanceChart');
if (performanceCtx && performanceData.length) {
  new Chart(performanceCtx, {
    type: 'line',
    data: {
      labels: performanceData.map(i => i.date),
      datasets: [
        {
          label: 'Profit estimé (Ar)',
          data: performanceData.map(i => i.profit),
          borderColor: '#C47A6A',
          backgroundColor: 'rgba(196,122,106,0.15)',
          fill: true,
          tension: 0.3,
        },
        {
          label: 'Animaux vivants',
          data: performanceData.map(i => i.alive),
          borderColor: '#6C9BD1',
          pointRadius: 2,
          tension: 0.3,
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: true, labels: { color: 'rgba(237,232,227,0.8)' } } },
      scales: {
        x: { ticks: { color: 'rgba(237,232,227,0.6)', font: { size: 11 } } },
        y: { ticks: { color: 'rgba(237,232,227,0.6)', font: { size: 11 } } }
      }
    }
  });
}

const mortalityData = <?= json_encode($chartMortality) ?>;
const mortalityCtx = document.getElementById('mortalityChart');
if (mortalityCtx && mortalityData.length) {
  new Chart(mortalityCtx, {
    type: 'bar',
    data: {
      labels: mortalityData.map(i => i.date),
      datasets: [
        {
          label: 'Animaux perdus',
          data: mortalityData.map(i => i.mortality),
          backgroundColor: 'rgba(196,122,106,0.75)',
          borderRadius: 4,
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: {
        x: { ticks: { color: 'rgba(237,232,227,0.6)', font: { size: 11 } } },
        y: { beginAtZero: true, ticks: { color: 'rgba(237,232,227,0.6)', font: { size: 11 }, precision: 0 } }
      }
    }
  });
}

const expenseCtx = document.getElementById('expenseChart');
if (expenseCtx) {
  new Chart(expenseCtx, {
    type: 'doughnut',
    data: {
      labels: expenseLabels,
      datasets: [{
        data: expenseData,
        backgroundColor: ['#C47A6A', '#6C9BD1', '#5B8266'],
        borderColor: 'rgba(28,26,25,0.9)',
        borderWidth: 2,
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: false } }
    }
  });
}
</script>
<?php endif; ?>
