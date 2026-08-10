<?php // src/views/admin/users.php ?>

<div class="fm">
  <div class="admin-page__head">
    <div>
      <p class="admin-page__eyebrow">Espace Administration</p>
      <h2 class="admin-page__title">Gestion des utilisateurs</h2>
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

  <!-- Barre de recherche et filtres par rôle -->
  <div class="admin-panel" style="margin-bottom:1.5rem;">
    <form method="GET" action="/admin/users" class="admin-search-bar">
      <input type="text" name="search" value="<?= htmlspecialchars($searchQuery ?? '') ?>" placeholder="Rechercher par nom, prénom ou email...">
      <button type="submit" class="admin-btn admin-btn--primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
        Rechercher
      </button>

      <div class="admin-filter-group">
        <span class="admin-filter-group__label">Filtre par rôle :</span>
        <a href="/admin/users" class="admin-filter-pill <?= empty($currentRole) ? 'is-active' : '' ?>">Tous</a>
        <a href="/admin/users?role=farmer" class="admin-filter-pill <?= $currentRole === 'farmer' ? 'is-active' : '' ?>">Éleveurs</a>
        <a href="/admin/users?role=supplier" class="admin-filter-pill <?= $currentRole === 'supplier' ? 'is-active' : '' ?>">Fournisseurs</a>
        <a href="/admin/users?role=client" class="admin-filter-pill <?= $currentRole === 'client' ? 'is-active' : '' ?>">Clients</a>
        <a href="/admin/users?role=admin" class="admin-filter-pill <?= $currentRole === 'admin' ? 'is-active' : '' ?>">Admins</a>
      </div>
    </form>
  </div>

  <!-- Tableau des utilisateurs -->
  <div class="admin-panel">
    <?php if (empty($users)): ?>
      <p class="admin-table__empty">Aucun utilisateur trouvé.</p>
    <?php else: ?>
      <table class="admin-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nom & prénom</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Type</th>
            <th>Localisation</th>
            <th>Statut</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $u): ?>
            <tr>
              <td>#<?= (int)$u['id'] ?></td>
              <td><strong><?= htmlspecialchars(($u['firstname'] ?? '') . ' ' . ($u['name'] ?? '')) ?></strong></td>
              <td><?= htmlspecialchars($u['email']) ?></td>
              <td><?= htmlspecialchars($u['phones'] ?: '—') ?></td>
              <td><span class="admin-badge admin-badge--neutral"><?= htmlspecialchars($u['account_type']) ?></span></td>
              <td><?= htmlspecialchars($u['localisation'] ?: '—') ?></td>
              <td>
                <?php $status = $u['status'] ?? 'active'; ?>
                <?php if ($status === 'active'): ?>
                  <span class="admin-badge admin-badge--success">Actif</span>
                <?php else: ?>
                  <span class="admin-badge admin-badge--danger"><?= htmlspecialchars($status) ?></span>
                <?php endif; ?>
              </td>
              <td class="admin-table-actions-cell">
                <div class="admin-table-actions">
                  <!-- Toggle actif / inactif -->
                  <form method="POST" action="/admin/users/<?= (int)$u['id'] ?>/toggle-status" style="display:inline;">
                    <?php if ($status === 'active'): ?>
                      <input type="hidden" name="status" value="inactive">
                      <button type="submit" class="admin-badge admin-badge--danger" style="border:none; cursor:pointer;">
                        Désactiver
                      </button>
                    <?php else: ?>
                      <input type="hidden" name="status" value="active">
                      <button type="submit" class="admin-badge admin-badge--success" style="border:none; cursor:pointer;">
                        Activer
                      </button>
                    <?php endif; ?>
                  </form>

                  <!-- Supprimer -->
                  <?php if ((int)$u['id'] !== (int)$_SESSION['user_id']): ?>
                    <form method="POST" action="/admin/users/<?= (int)$u['id'] ?>/delete" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer définitivement cet utilisateur ?');" style="display:inline;">
                      <button type="submit" class="admin-btn--link is-danger" style="font-size:0.8rem;">
                        Supprimer
                      </button>
                    </form>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>
