<?php // src/views/admin/users.php ?>

<div class="fm">
  <div class="fm__head">
    <div>
      <p class="fm__eyebrow">Espace Administration</p>
      <h2 class="fm__pagetitle">Gestion des Utilisateurs</h2>
    </div>
  </div>

  <?php if (!empty($success)): ?>
    <div style="background:#e6f4ea; color:#137333; padding:0.85rem 1.25rem; border-radius:8px; margin-bottom:1.5rem; font-weight:500; border:1px solid #ceead6;">
      <?= htmlspecialchars($success) ?>
    </div>
  <?php endif; ?>

  <?php if (!empty($error)): ?>
    <div style="background:#fce8e6; color:#c5221f; padding:0.85rem 1.25rem; border-radius:8px; margin-bottom:1.5rem; font-weight:500; border:1px solid #fad2cf;">
      <?= htmlspecialchars($error) ?>
    </div>
  <?php endif; ?>

  <!-- Barre de Recherche et Filtres par Rôle -->
  <div class="fm__panel" style="background:#fff; padding:1.25rem; border-radius:12px; margin-bottom:1.5rem; border:1px solid #e2e8f0;">
    <form method="GET" action="/admin/users" style="display:flex; flex-wrap:wrap; gap:1rem; align-items:center; justify-content:space-between;">
      
      <div style="display:flex; gap:0.5rem; align-items:center; flex:1; min-width:260px;">
        <input type="text" name="search" value="<?= htmlspecialchars($searchQuery ?? '') ?>" placeholder="Rechercher par nom, prénom ou email..." style="width:100%; padding:0.6rem 1rem; border:1px solid #cbd5e1; border-radius:8px; font-size:0.9rem;">
        <button type="submit" class="fm__cta" style="padding:0.6rem 1.2rem; background:#0f172a; white-space:nowrap;">Rechercher</button>
      </div>

      <div style="display:flex; gap:0.5rem; align-items:center;">
        <span style="font-size:0.85rem; font-weight:600; color:#64748b;">Filtre par rôle :</span>
        <a href="/admin/users" class="fm__badge" style="background:<?= empty($currentRole) ? '#0f172a' : '#f1f5f9' ?>; color:<?= empty($currentRole) ? '#fff' : '#475569' ?>; text-decoration:none; padding:0.4rem 0.75rem;">Tous</a>
        <a href="/admin/users?role=farmer" class="fm__badge" style="background:<?= $currentRole === 'farmer' ? '#15803d' : '#f1f5f9' ?>; color:<?= $currentRole === 'farmer' ? '#fff' : '#475569' ?>; text-decoration:none; padding:0.4rem 0.75rem;">Éleveurs</a>
        <a href="/admin/users?role=supplier" class="fm__badge" style="background:<?= $currentRole === 'supplier' ? '#0284c7' : '#f1f5f9' ?>; color:<?= $currentRole === 'supplier' ? '#fff' : '#475569' ?>; text-decoration:none; padding:0.4rem 0.75rem;">Fournisseurs</a>
        <a href="/admin/users?role=client" class="fm__badge" style="background:<?= $currentRole === 'client' ? '#7c3aed' : '#f1f5f9' ?>; color:<?= $currentRole === 'client' ? '#fff' : '#475569' ?>; text-decoration:none; padding:0.4rem 0.75rem;">Clients</a>
        <a href="/admin/users?role=admin" class="fm__badge" style="background:<?= $currentRole === 'admin' ? '#dc2626' : '#f1f5f9' ?>; color:<?= $currentRole === 'admin' ? '#fff' : '#475569' ?>; text-decoration:none; padding:0.4rem 0.75rem;">Admins</a>
      </div>

    </form>
  </div>

  <!-- Tableau des Utilisateurs -->
  <div class="fm__panel" style="background:#fff; padding:1.5rem; border-radius:12px; border:1px solid #e2e8f0;">
    <?php if (empty($users)): ?>
      <p style="text-align:center; padding:2rem; color:#64748b;">Aucun utilisateur trouvé.</p>
    <?php else: ?>
      <table class="fm__table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nom & Prénom</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Type</th>
            <th>Localisation</th>
            <th>Statut</th>
            <th>Actions Administrateur</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $u): ?>
            <tr>
              <td>#<?= (int)$u['id'] ?></td>
              <td><strong><?= htmlspecialchars(($u['firstname'] ?? '') . ' ' . ($u['name'] ?? '')) ?></strong></td>
              <td><?= htmlspecialchars($u['email']) ?></td>
              <td><?= htmlspecialchars($u['phones'] ?: '—') ?></td>
              <td>
                <span class="fm__badge" style="background:#f1f5f9; color:#334155; font-weight:600;">
                  <?= htmlspecialchars($u['account_type']) ?>
                </span>
              </td>
              <td><?= htmlspecialchars($u['localisation'] ?: '—') ?></td>
              <td>
                <?php $status = $u['status'] ?? 'active'; ?>
                <?php if ($status === 'active'): ?>
                  <span class="fm__badge" style="background:#dcfce7; color:#15803d; font-weight:600;">Actif</span>
                <?php else: ?>
                  <span class="fm__badge" style="background:#fee2e2; color:#dc2626; font-weight:600;"><?= htmlspecialchars($status) ?></span>
                <?php endif; ?>
              </td>
              <td>
                <div style="display:flex; gap:0.5rem; align-items:center;">
                  <!-- Toggle Actif / Inactif -->
                  <form method="POST" action="/admin/users/<?= (int)$u['id'] ?>/toggle-status" style="display:inline;">
                    <?php if ($status === 'active'): ?>
                      <input type="hidden" name="status" value="inactive">
                      <button type="submit" style="background:#fef3c7; color:#92400e; border:none; padding:0.35rem 0.75rem; border-radius:6px; font-weight:600; cursor:pointer; font-size:0.8rem;">
                        Désactiver
                      </button>
                    <?php else: ?>
                      <input type="hidden" name="status" value="active">
                      <button type="submit" style="background:#dcfce7; color:#15803d; border:none; padding:0.35rem 0.75rem; border-radius:6px; font-weight:600; cursor:pointer; font-size:0.8rem;">
                        Activer
                      </button>
                    <?php endif; ?>
                  </form>

                  <!-- Supprimer -->
                  <?php if ((int)$u['id'] !== (int)$_SESSION['user_id']): ?>
                    <form method="POST" action="/admin/users/<?= (int)$u['id'] ?>/delete" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer définitivement cet utilisateur ?');" style="display:inline;">
                      <button type="submit" style="background:#fee2e2; color:#dc2626; border:none; padding:0.35rem 0.75rem; border-radius:6px; font-weight:600; cursor:pointer; font-size:0.8rem;">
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
