<?php // src/views/store/clients.php ?>

<div class="st">
  <div class="st__head">
    <div>
      <p class="st__eyebrow">Magasin — <?= htmlspecialchars($store['name']) ?></p>
      <h2 class="st__pagetitle">Gestion des Clients du Magasin</h2>
    </div>
    <button class="st__cta" onclick="document.getElementById('newClientModal').style.display='flex'">+ Nouveau Client</button>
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

  <div class="st__row1" style="grid-template-columns: 2fr 1fr; gap:1.5rem;">

    <!-- Liste des clients du magasin -->
    <div class="st__panel">
      <div class="st__panel-head"><span class="st__panel-title">Fiches Clients Magasin (<?= count($clients) ?>)</span></div>
      <?php if (empty($clients)): ?>
        <p style="padding:1.5rem; color:#666; text-align:center;">Aucun client enregistré pour ce magasin.</p>
      <?php else: ?>
        <table class="st__table">
          <thead>
            <tr>
              <th><input type="checkbox" id="selectAll" /></th>
              <th>Nom & Prénom</th>
              <th>Email / Téléphone</th>
              <th>Commandes</th>
              <th>Total Dépensé</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($clients as $client): ?>
            <tr>
              <td><input type="checkbox" class="client-select" value="<?= (int)($client['user_id'] ?? $client['id']) ?>" /></td>
              <td>
                <strong><?= htmlspecialchars($client['name']) ?></strong>
                <?php if (!empty($client['notes'])): ?>
                  <br><small style="color:#777;"><?= htmlspecialchars($client['notes']) ?></small>
                <?php endif; ?>
              </td>
              <td>
                <?= htmlspecialchars($client['email'] ?: '—') ?>
                <br><small style="color:#666;"><?= htmlspecialchars($client['phone'] ?: '') ?></small>
              </td>
              <td><?= (int)$client['nb_orders'] ?></td>
              <td><strong><?= number_format((float)$client['total_spent'], 0, ',', ' ') ?> Ar</strong></td>
              <td>
                <div style="display:flex; gap:0.5rem; align-items:center;">
                  <button type="button" class="st__action-btn" onclick='openEditModal(<?= json_encode($client) ?>)' style="background:none; border:none; color:#2563eb; cursor:pointer; font-weight:500;">
                    Éditer
                  </button>
                  <form method="POST" action="/store/<?= $store['id'] ?>/clients/<?= (int)$client['id'] ?>/delete" onsubmit="return confirm('Supprimer ce client du magasin ?');">
                    <button type="submit" style="background:none; border:none; color:#dc2626; cursor:pointer; font-weight:500;">Supprimer</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>

    <!-- Formulaire de notification -->
    <div class="st__panel">
      <div class="st__panel-head"><span class="st__panel-title">Envoyer une notification</span></div>
      <form method="POST" action="/store/<?= $store['id'] ?>/clients/notify">
        <div style="margin-bottom:1rem">
          <label for="message" style="display:block; margin-bottom:0.5rem; font-weight:500; font-size:0.9rem; color:#374151;">Message de notification</label>
          <textarea name="message" id="message" rows="6" style="width:100%; padding:0.75rem; border:1px solid #d1d5db; border-radius:0.5rem; font-family:inherit; font-size:0.9rem;" placeholder="Rédigez votre message pour les clients sélectionnés..." required></textarea>
        </div>
        <input type="hidden" id="userIds" name="user_ids" value="[]" />
        <button type="submit" class="st__cta st__cta--full">Envoyer la notification</button>
      </form>
    </div>

  </div>
</div>

<!-- Modal Création Client -->
<div id="newClientModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">
  <div style="background:#fff; width:90%; max-width:500px; padding:2rem; border-radius:12px; box-shadow:0 20px 25px -5px rgba(0,0,0,0.1);">
    <h3 style="margin-top:0; font-size:1.25rem; font-weight:600; color:#111827;">Nouveau Client de Magasin</h3>
    <form method="POST" action="/store/<?= $store['id'] ?>/clients/new">
      <div style="margin-bottom:1rem;">
        <label style="display:block; font-size:0.875rem; font-weight:500; margin-bottom:0.35rem;">Nom complet *</label>
        <input type="text" name="name" required style="width:100%; padding:0.6rem; border:1px solid #d1d5db; border-radius:6px;">
      </div>
      <div style="margin-bottom:1rem;">
        <label style="display:block; font-size:0.875rem; font-weight:500; margin-bottom:0.35rem;">Email</label>
        <input type="email" name="email" style="width:100%; padding:0.6rem; border:1px solid #d1d5db; border-radius:6px;">
      </div>
      <div style="margin-bottom:1rem;">
        <label style="display:block; font-size:0.875rem; font-weight:500; margin-bottom:0.35rem;">Téléphone</label>
        <input type="text" name="phone" style="width:100%; padding:0.6rem; border:1px solid #d1d5db; border-radius:6px;">
      </div>
      <div style="margin-bottom:1rem;">
        <label style="display:block; font-size:0.875rem; font-weight:500; margin-bottom:0.35rem;">Adresse</label>
        <input type="text" name="address" style="width:100%; padding:0.6rem; border:1px solid #d1d5db; border-radius:6px;">
      </div>
      <div style="margin-bottom:1.5rem;">
        <label style="display:block; font-size:0.875rem; font-weight:500; margin-bottom:0.35rem;">Notes / Remarques</label>
        <textarea name="notes" rows="2" style="width:100%; padding:0.6rem; border:1px solid #d1d5db; border-radius:6px;"></textarea>
      </div>
      <div style="display:flex; justify-content:flex-end; gap:0.75rem;">
        <button type="button" onclick="document.getElementById('newClientModal').style.display='none'" style="padding:0.6rem 1.2rem; background:#f3f4f6; border:none; border-radius:6px; cursor:pointer;">Annuler</button>
        <button type="submit" class="st__cta">Enregistrer</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Modification Client -->
<div id="editClientModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">
  <div style="background:#fff; width:90%; max-width:500px; padding:2rem; border-radius:12px; box-shadow:0 20px 25px -5px rgba(0,0,0,0.1);">
    <h3 style="margin-top:0; font-size:1.25rem; font-weight:600; color:#111827;">Modifier le Client</h3>
    <form id="editClientForm" method="POST" action="">
      <div style="margin-bottom:1rem;">
        <label style="display:block; font-size:0.875rem; font-weight:500; margin-bottom:0.35rem;">Nom complet *</label>
        <input type="text" id="edit_name" name="name" required style="width:100%; padding:0.6rem; border:1px solid #d1d5db; border-radius:6px;">
      </div>
      <div style="margin-bottom:1rem;">
        <label style="display:block; font-size:0.875rem; font-weight:500; margin-bottom:0.35rem;">Email</label>
        <input type="email" id="edit_email" name="email" style="width:100%; padding:0.6rem; border:1px solid #d1d5db; border-radius:6px;">
      </div>
      <div style="margin-bottom:1rem;">
        <label style="display:block; font-size:0.875rem; font-weight:500; margin-bottom:0.35rem;">Téléphone</label>
        <input type="text" id="edit_phone" name="phone" style="width:100%; padding:0.6rem; border:1px solid #d1d5db; border-radius:6px;">
      </div>
      <div style="margin-bottom:1rem;">
        <label style="display:block; font-size:0.875rem; font-weight:500; margin-bottom:0.35rem;">Adresse</label>
        <input type="text" id="edit_address" name="address" style="width:100%; padding:0.6rem; border:1px solid #d1d5db; border-radius:6px;">
      </div>
      <div style="margin-bottom:1.5rem;">
        <label style="display:block; font-size:0.875rem; font-weight:500; margin-bottom:0.35rem;">Notes / Remarques</label>
        <textarea id="edit_notes" name="notes" rows="2" style="width:100%; padding:0.6rem; border:1px solid #d1d5db; border-radius:6px;"></textarea>
      </div>
      <div style="display:flex; justify-content:flex-end; gap:0.75rem;">
        <button type="button" onclick="document.getElementById('editClientModal').style.display='none'" style="padding:0.6rem 1.2rem; background:#f3f4f6; border:none; border-radius:6px; cursor:pointer;">Annuler</button>
        <button type="submit" class="st__cta">Mettre à jour</button>
      </div>
    </form>
  </div>
</div>

<script>
document.getElementById('selectAll')?.addEventListener('change', function() {
  const checked = this.checked;
  document.querySelectorAll('.client-select').forEach(cb => cb.checked = checked);
  updateUserIds();
});

document.querySelectorAll('.client-select').forEach(cb => {
  cb.addEventListener('change', updateUserIds);
});

function updateUserIds() {
  const selected = Array.from(document.querySelectorAll('.client-select:checked')).map(cb => cb.value);
  document.getElementById('userIds').value = JSON.stringify(selected);
}

function openEditModal(client) {
  document.getElementById('editClientForm').action = '/store/<?= $store['id'] ?>/clients/' + client.id + '/edit';
  document.getElementById('edit_name').value = client.name || '';
  document.getElementById('edit_email').value = client.email || '';
  document.getElementById('edit_phone').value = client.phone || '';
  document.getElementById('edit_address').value = client.address || '';
  document.getElementById('edit_notes').value = client.notes || '';
  document.getElementById('editClientModal').style.display = 'flex';
}
</script>