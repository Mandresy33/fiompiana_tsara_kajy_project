<?php // src/views/store/clients.php ?>

<div class="st">
  <div class="st__head">
    <div>
      <p class="st__eyebrow">Store — <?= htmlspecialchars($store['name']) ?></p>
      <h2 class="st__pagetitle">Clients</h2>
    </div>
  </div>

  <div class="st__row1">

    <!-- Liste des clients -->
    <div class="st__panel">
      <div class="st__panel-head"><span class="st__panel-title">Clients</span></div>
      <table class="st__table">
        <thead>
          <tr>
            <th><input type="checkbox" id="selectAll" /></th>
            <th>Nom</th>
            <th>Email</th>
            <th>Commandes</th>
            <th>Montant total</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($clients as $client): ?>
          <tr>
            <td><input type="checkbox" class="client-select" value="<?= (int)$client['user_id'] ?>" /></td>
            <td><?= htmlspecialchars($client['client_firstname'] . ' ' . $client['client_name']) ?></td>
            <td><?= htmlspecialchars($client['client_email']) ?></td>
            <td><?= (int)$client['order_count'] ?></td>
            <td><?= number_format((float)$client['total_spent'], 0, ',', ' ') ?> Ar</td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- Formulaire de notification -->
    <div class="st__panel">
      <div class="st__panel-head"><span class="st__panel-title">Envoyer une notification</span></div>
      <form method="POST" action="/store/<?= $store['id'] ?>/clients/notify">
        <div style="margin-bottom:1rem">
          <label for="message" style="display:block; margin-bottom:0.5rem; font-weight:500;">Message</label>
          <textarea name="message" id="message" rows="5" style="width:100%; padding:0.75rem; border:1px solid #ddd; border-radius:0.375rem;" required></textarea>
        </div>
        <input type="hidden" id="userIds" name="user_ids" value="[]" />
        <button type="submit" class="st__cta st__cta--full">Envoyer</button>
      </form>
    </div>

  </div>
</div>

<script>
document.getElementById('selectAll').addEventListener('change', function() {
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
</script>