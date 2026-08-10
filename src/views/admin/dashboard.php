<?php // src/views/admin/dashboard.php ?>

<div class="fm">
  <div class="admin-page__head">
    <div>
      <p class="admin-page__eyebrow">Espace Administration</p>
      <h2 class="admin-page__title">Tableau de bord Administrateur</h2>
    </div>
    <div class="admin-page__actions">
      <a href="/admin/users" class="admin-btn admin-btn--primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.5 3-6 6.5-6s6.5 2.5 6.5 6"/><circle cx="17" cy="8.5" r="2.8"/><path d="M15.5 14.2c2.7.4 4.5 2.5 4.5 5.8"/></svg>
        Gérer les utilisateurs
      </a>
      <a href="/admin/trainings/new" class="admin-btn admin-btn--success">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
        Nouvelle formation
      </a>
    </div>
  </div>

  <!-- Grille de KPI -->
  <div class="admin-kpi-grid">

    <div class="admin-kpi-card">
      <div class="admin-kpi-icon admin-kpi-icon--blue">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.5 3-6 6.5-6s6.5 2.5 6.5 6"/><circle cx="17" cy="8.5" r="2.8"/><path d="M15.5 14.2c2.7.4 4.5 2.5 4.5 5.8"/></svg>
      </div>
      <div>
        <span class="admin-kpi-label">Total utilisateurs</span>
        <span class="admin-kpi-value"><?= (int)$stats['total_users'] ?></span>
        <div class="admin-kpi-sub">
          <span class="admin-kpi-dot admin-kpi-dot--on"></span> <?= (int)$stats['active_users'] ?> actifs
          <span class="admin-kpi-dot admin-kpi-dot--off"></span> <?= (int)$stats['inactive_users'] ?> inactifs/bannis
        </div>
      </div>
    </div>

    <div class="admin-kpi-card">
      <div class="admin-kpi-icon admin-kpi-icon--green">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 21c8 0 14-6 14-14V4h-3C8 4 4 10 4 18v3"/><path d="M5 21c3-3 6-6 12-11"/></svg>
      </div>
      <div>
        <span class="admin-kpi-label">Éleveurs</span>
        <span class="admin-kpi-value"><?= (int)$stats['total_farmers'] ?></span>
        <div class="admin-kpi-sub">Producteurs inscrits</div>
      </div>
    </div>

    <div class="admin-kpi-card">
      <div class="admin-kpi-icon admin-kpi-icon--sky">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l1.5-5h15L21 9"/><path d="M3 9a2.5 2.5 0 0 0 5 0 2.5 2.5 0 0 0 5 0 2.5 2.5 0 0 0 5 0 2.5 2.5 0 0 0 5 0"/><path d="M5 9v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V9"/></svg>
      </div>
      <div>
        <span class="admin-kpi-label">Fournisseurs & magasins</span>
        <span class="admin-kpi-value"><?= (int)$stats['total_suppliers'] ?></span>
        <div class="admin-kpi-sub"><?= (int)$stats['total_stores'] ?> magasins actifs</div>
      </div>
    </div>

    <div class="admin-kpi-card">
      <div class="admin-kpi-icon admin-kpi-icon--violet">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1.4"/><circle cx="18" cy="21" r="1.4"/><path d="M2.5 3h2l2.7 12.4a2 2 0 0 0 2 1.6h8.1a2 2 0 0 0 2-1.6L21 8H6"/></svg>
      </div>
      <div>
        <span class="admin-kpi-label">Clients & demandes</span>
        <span class="admin-kpi-value"><?= (int)$stats['total_clients'] ?></span>
        <div class="admin-kpi-sub"><?= (int)$stats['total_demands'] ?> demandes publiées</div>
      </div>
    </div>

    <div class="admin-kpi-card">
      <div class="admin-kpi-icon admin-kpi-icon--amber">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5.5C4 4.1 5.1 3 6.5 3H12v18H6.5A2.5 2.5 0 0 1 4 18.5v-13Z"/><path d="M20 5.5C20 4.1 18.9 3 17.5 3H12v18h5.5a2.5 2.5 0 0 0 2.5-2.5v-13Z"/></svg>
      </div>
      <div>
        <span class="admin-kpi-label">Formations & guides</span>
        <span class="admin-kpi-value"><?= (int)$stats['total_trainings'] ?></span>
        <div class="admin-kpi-sub">Fiches en ligne</div>
      </div>
    </div>

  </div>

  <!-- Dernières Inscriptions -->
  <div class="admin-panel">
    <div class="admin-panel__head">
      <h3 class="admin-panel__title">Derniers utilisateurs inscrits</h3>
      <a href="/admin/users" class="admin-panel__link">
        Voir tous les utilisateurs
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
      </a>
    </div>

    <table class="admin-table">
      <thead>
        <tr>
          <th>Nom & prénom</th>
          <th>Email</th>
          <th>Type de compte</th>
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
            <td><span class="admin-badge admin-badge--neutral"><?= htmlspecialchars($u['account_type']) ?></span></td>
            <td><?= htmlspecialchars($u['localisation'] ?: 'Non renseigné') ?></td>
            <td>
              <?php if (($u['status'] ?? 'active') === 'active'): ?>
                <span class="admin-badge admin-badge--success">Actif</span>
              <?php else: ?>
                <span class="admin-badge admin-badge--danger">Inactif</span>
              <?php endif; ?>
            </td>
            <td>
              <a href="/admin/users?search=<?= urlencode($u['email']) ?>" class="admin-btn--link">Gérer</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
