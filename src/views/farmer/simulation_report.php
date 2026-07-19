<?php
// src/views/farmer/simulation_report.php
// Variables : $project, $simulation, $statusLabels
?>
<div class="fm">

  <div class="fm__head">
    <div>
      <p class="fm__eyebrow">Rapport de simulation</p>
      <h2 class="fm__pagetitle"><?= htmlspecialchars($project['name']) ?></h2>
    </div>
    <a href="/farmer/projects" class="fm__back">← Retour</a>
  </div>

  <div class="fm__sim-banner">
    <span class="fm__badge fm__badge--<?= $project['status'] ?>">
      <?= htmlspecialchars($statusLabels[$project['status']] ?? $project['status']) ?>
    </span>
    <p>Voici les résultats calculés automatiquement à partir de votre budget initial
       (<?= number_format((float)$project['inital_budget'], 0, ',', ' ') ?> Ar) et du type d'élevage
       « <?= htmlspecialchars($project['type_wording']) ?> ».</p>
  </div>

  <!-- KPI simulation -->
  <div class="fm__kpi">
    <div class="fm__kpi-card">
      <span class="fm__kpi-label">Coût total estimé</span>
      <span class="fm__kpi-value"><?= number_format((float)$simulation['estimatedTotalCost'], 0, ',', ' ') ?> Ar</span>
    </div>
    <div class="fm__kpi-card">
      <span class="fm__kpi-label">Coût journalier</span>
      <span class="fm__kpi-value"><?= number_format((float)$simulation['dailyCost'], 0, ',', ' ') ?> Ar</span>
    </div>
    <div class="fm__kpi-card">
      <span class="fm__kpi-label">Revenu estimé</span>
      <span class="fm__kpi-value"><?= number_format((float)$simulation['estimatedIncome'], 0, ',', ' ') ?> Ar</span>
    </div>
    <div class="fm__kpi-card <?= (float)$simulation['estimatedProfit'] < 0 ? 'fm__kpi-card--alert' : '' ?>">
      <span class="fm__kpi-label">Profit estimé</span>
      <span class="fm__kpi-value"><?= number_format((float)$simulation['estimatedProfit'], 0, ',', ' ') ?> Ar</span>
    </div>
    <div class="fm__kpi-card">
      <span class="fm__kpi-label">Date de vente optimale</span>
      <span class="fm__kpi-value">Jour <?= (int)$simulation['optimalSaleDate'] ?></span>
    </div>
    <div class="fm__kpi-card">
      <span class="fm__kpi-label">Poids cible estimé</span>
      <span class="fm__kpi-value"><?= (int)$simulation['estimatedWeight'] ?> kg</span>
    </div>
  </div>

  <?php if ((float)$simulation['estimatedProfit'] < 0): ?>
    <div class="fm__form-error">
      Attention : la simulation indique un profit négatif avec ce budget. Vous pouvez ajuster
      le budget ou le type d'élevage en créant un nouveau projet, ou démarrer quand même ce projet
      si vous jugez les hypothèses différentes de votre situation réelle.
    </div>
  <?php endif; ?>

  <?php if ($project_status === \App\Core\Enums::STATUS_NOT_STARTED): ?>
    <div class="fm__panel fm__panel--full fm__validate-box">
      <h3>Prêt à démarrer ?</h3>
      <p>Valider ce projet passera son statut de <strong>Brouillon</strong> à <strong>Actif</strong>,
         active le suivi journalier et le centre d'alertes intelligentes.</p>
      <div class="fm__form-actions">
        <form method="POST" action="/farmer/projects/<?= $project['id'] ?>/validate"
              onsubmit="return confirm('Confirmer le démarrage de ce projet ?');">
          <button type="submit" class="fm__cta">Valider et démarrer le projet</button>
        </form>
        <a href="/farmer/projects/<?= $project['id'] ?>/cancel" class="fm__btn-ghost">Annuler ce projet</a>
      </div>
    </div>
  <?php else: ?>
    <div class="fm__form-actions">
      <a href="/farmer/projects/<?= $project['id'] ?>" class="fm__cta">Voir le tableau de bord →</a>
    </div>
  <?php endif; ?>

</div>
