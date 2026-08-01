<?php // src/views/admin/dashboard.php ?>

<div class="fm">
  <div class="fm__head">
    <div>
      <p class="fm__eyebrow">Espace Administration</p>
      <h2 class="fm__pagetitle">Tableau de bord Administrateur</h2>
    </div>
    <div>
      <a href="/admin/users" class="fm__cta" style="background:#2563eb;">Gérer les utilisateurs</a>
      <a href="/admin/trainings/new" class="fm__cta" style="background:#16a34a; margin-left:0.5rem;">+ Nouvelle formation</a>
    </div>
  </div>

  <!-- KPI Cards Grid -->
  <div class="fm__kpi" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:1.25rem; margin-bottom:2rem;">
    
    <div class="fm__kpi-card" style="background:#fff; padding:1.25rem; border-radius:12px; border:1px solid #e2e8f0; box-shadow:0 2px 4px rgba(0,0,0,0.03);">
      <span class="fm__kpi-label" style="color:#64748b; font-size:0.85rem; font-weight:600; text-transform:uppercase;">Total Utilisateurs</span>
      <span class="fm__kpi-value" style="font-size:2rem; font-weight:800; color:#0f172a; display:block; margin-top:0.25rem;"><?= (int)$stats['total_users'] ?></span>
      <div style="font-size:0.8rem; color:#16a34a; margin-top:0.5rem; font-weight:500;">
        🟢 <?= (int)$stats['active_users'] ?> actifs · 🔴 <?= (int)$stats['inactive_users'] ?> inactifs/bannis
      </div>
    </div>

    <div class="fm__kpi-card" style="background:#fff; padding:1.25rem; border-radius:12px; border:1px solid #e2e8f0; box-shadow:0 2px 4px rgba(0,0,0,0.03);">
      <span class="fm__kpi-label" style="color:#64748b; font-size:0.85rem; font-weight:600; text-transform:uppercase;">Éleveurs (Farmers)</span>
      <span class="fm__kpi-value" style="font-size:2rem; font-weight:800; color:#15803d; display:block; margin-top:0.25rem;"><?= (int)$stats['total_farmers'] ?></span>
      <div style="font-size:0.8rem; color:#64748b; margin-top:0.5rem;">Producteurs inscrits</div>
    </div>

    <div class="fm__kpi-card" style="background:#fff; padding:1.25rem; border-radius:12px; border:1px solid #e2e8f0; box-shadow:0 2px 4px rgba(0,0,0,0.03);">
      <span class="fm__kpi-label" style="color:#64748b; font-size:0.85rem; font-weight:600; text-transform:uppercase;">Fournisseurs & Stores</span>
      <span class="fm__kpi-value" style="font-size:2rem; font-weight:800; color:#0284c7; display:block; margin-top:0.25rem;"><?= (int)$stats['total_suppliers'] ?></span>
      <div style="font-size:0.8rem; color:#64748b; margin-top:0.5rem;"> <?= (int)$stats['total_stores'] ?> magasins actifs</div>
    </div>

    <div class="fm__kpi-card" style="background:#fff; padding:1.25rem; border-radius:12px; border:1px solid #e2e8f0; box-shadow:0 2px 4px rgba(0,0,0,0.03);">
      <span class="fm__kpi-label" style="color:#64748b; font-size:0.85rem; font-weight:600; text-transform:uppercase;">Clients & Demandes</span>
      <span class="fm__kpi-value" style="font-size:2rem; font-weight:800; color:#7c3aed; display:block; margin-top:0.25rem;"><?= (int)$stats['total_clients'] ?></span>
      <div style="font-size:0.8rem; color:#64748b; margin-top:0.5rem;"> <?= (int)$stats['total_demands'] ?> demandes publiées</div>
    </div>

    <div class="fm__kpi-card" style="background:#fff; padding:1.25rem; border-radius:12px; border:1px solid #e2e8f0; box-shadow:0 2px 4px rgba(0,0,0,0.03);">
      <span class="fm__kpi-label" style="color:#64748b; font-size:0.85rem; font-weight:600; text-transform:uppercase;">Formations & Guides</span>
      <span class="fm__kpi-value" style="font-size:2rem; font-weight:800; color:#ea580c; display:block; margin-top:0.25rem;"><?= (int)$stats['total_trainings'] ?></span>
      <div style="font-size:0.8rem; color:#64748b; margin-top:0.5rem;"> Fiches en ligne</div>
    </div>

  </div>

  <!-- Dernières Inscriptions -->
  <div class="fm__panel" style="background:#fff; padding:1.5rem; border-radius:12px; border:1px solid #e2e8f0;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
      <h3 style="margin:0; font-size:1.1rem; font-weight:700; color:#0f172a;">Derniers Utilisateurs Inscrits</h3>
      <a href="/admin/users" style="color:#2563eb; text-decoration:none; font-weight:600; font-size:0.9rem;">Voir tous les utilisateurs →</a>
    </div>

    <table class="fm__table">
      <thead>
        <tr>
          <th>Nom & Prénom</th>
          <th>Email</th>
          <th>Type de Compte</th>
          <th>Localisation</th>
          <th>Statut</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($recentUsers as $u): ?>
          <tr>
            <td><strong><?= htmlspecialchars(($u['firstname'] ?? '') . ' ' . ($u['name'] ?? '')) ?></strong></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td>
              <span class="fm__badge" style="background:#f1f5f9; color:#334155; font-weight:600;">
                <?= htmlspecialchars($u['account_type']) ?>
              </span>
            </td>
            <td><?= htmlspecialchars($u['localisation'] ?: 'Non renseigné') ?></td>
            <td>
              <?php if (($u['status'] ?? 'active') === 'active'): ?>
                <span class="fm__badge fm__badge--finished" style="background:#dcfce7; color:#15803d;">Actif</span>
              <?php else: ?>
                <span class="fm__badge" style="background:#fee2e2; color:#dc2626;">Inactif</span>
              <?php endif; ?>
            </td>
            <td>
              <a href="/admin/users?search=<?= urlencode($u['email']) ?>" class="fm__action">Gérer</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
