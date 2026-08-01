<?php // src/views/client/demands.php
// Variables : $demands, $counts
?>
<div class="fm">

  <div class="fm__head">
    <div>
      <p class="fm__eyebrow">Espace Client — E-vidy</p>
      <h2 class="fm__pagetitle">Mes demandes d'achat</h2>
    </div>
    <a href="/client/demands/new" class="fm__cta">+ Nouvelle demande</a>
  </div>

  <div class="fm__kpi">
    <div class="fm__kpi-card fm__kpi-card--active">
      <span class="fm__kpi-label">Ouvertes</span>
      <span class="fm__kpi-value"><?= (int)($counts['open'] ?? 0) ?></span>
    </div>
    <div class="fm__kpi-card">
      <span class="fm__kpi-label">Prises en charge</span>
      <span class="fm__kpi-value"><?= (int)($counts['closed'] ?? 0) ?></span>
    </div>
  </div>

  <div class="fm__panel fm__panel--full">
    <?php if (empty($demands)): ?>
      <p class="fm__empty">
        Vous n'avez publié aucune demande pour l'instant.<br>
        Décrivez le produit que vous recherchez et les éleveurs intéressés pourront vous contacter.
      </p>
    <?php else: ?>
      <table class="fm__table">
        <thead>
          <tr>
            <th>Produit</th><th>Catégorie</th><th>Quantité</th>
            <th>Prix proposé</th><th>Statut</th><th></th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($demands as $d): ?>
          <tr>
            <td class="fm__table-name"><?= htmlspecialchars($d['product_name']) ?></td>
            <td><?= htmlspecialchars($d['category_name']) ?></td>
            <td><?= (float)$d['quantity'] ?></td>
            <td><?= number_format((float)$d['unit_price'], 0, ',', ' ') ?> Ar</td>
            <td>
              <span class="fm__badge <?= $d['isAvailable'] ? 'fm__badge--in_progress' : 'fm__badge--finished' ?>">
                <?= $d['isAvailable'] ? 'Ouverte' : 'Prise en charge' ?>
              </span>
            </td>
            <td>
              <a href="/client/demands/<?= (int)$d['id'] ?>" class="fm__action">Voir</a>
              <?php if ($d['isAvailable']): ?>
                &nbsp;·&nbsp;
                <a href="/client/demands/<?= (int)$d['id'] ?>/edit" class="fm__action">Modifier</a>
                &nbsp;·&nbsp;
                <button type="button" class="fm__action"
                        style="background:none;border:none;cursor:pointer;color:#b64d4d;"
                        onclick="openDeleteModal(<?= (int)$d['id'] ?>, '<?= htmlspecialchars(addslashes($d['product_name'])) ?>')">
                  Retirer
                </button>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>

</div>

<!-- Modale de confirmation de suppression -->
<div id="deleteConfirmModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.65); backdrop-filter:blur(4px); z-index:99999; align-items:center; justify-content:center; opacity:0; transition:opacity 0.25s ease;">
  <div style="background:#ffffff; border-radius:16px; padding:2rem; width:90%; max-width:420px; box-shadow:0 25px 50px -12px rgba(0,0,0,0.25); text-align:center; transform:scale(0.95); transition:transform 0.25s ease;">
    <div style="width:56px;height:56px;background:#fee2e2;color:#dc2626;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1.25rem;">
      <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <polyline points="3 6 5 6 21 6"></polyline>
        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"></path>
      </svg>
    </div>
    <h3 style="margin:0 0 0.5rem; font-size:1.15rem; font-weight:700; color:#1e293b;">Retirer cette demande ?</h3>
    <p id="deleteModalText" style="margin:0 0 1.5rem; color:#64748b; font-size:0.9rem; line-height:1.5;">
      Cette demande sera retirée et ne sera plus visible par les éleveurs.
    </p>
    <div style="display:flex; gap:0.75rem; justify-content:center;">
      <button id="cancelDeleteBtn" style="flex:1; padding:0.75rem 1rem; border:1px solid #cbd5e1; background:#f8fafc; color:#475569; border-radius:8px; font-weight:600; cursor:pointer;">
        Annuler
      </button>
      <form id="deleteConfirmForm" method="POST" action="" style="flex:1;">
        <button type="submit" style="width:100%; padding:0.75rem 1rem; background:#dc2626; color:#ffffff; border:none; border-radius:8px; font-weight:600; cursor:pointer;">
          Retirer la demande
        </button>
      </form>
    </div>
  </div>
</div>

<script>
function openDeleteModal(demandId, productName) {
  const modal = document.getElementById('deleteConfirmModal');
  const form  = document.getElementById('deleteConfirmForm');
  const text  = document.getElementById('deleteModalText');

  form.action = '/client/demands/' + demandId + '/delete';
  text.textContent = 'La demande pour "' + productName + '" sera retirée et ne sera plus visible par les éleveurs.';

  modal.style.display = 'flex';
  setTimeout(() => {
    modal.style.opacity = '1';
    modal.firstElementChild.style.transform = 'scale(1)';
  }, 10);
}

document.getElementById('cancelDeleteBtn')?.addEventListener('click', function() {
  const modal = document.getElementById('deleteConfirmModal');
  modal.style.opacity = '0';
  modal.firstElementChild.style.transform = 'scale(0.95)';
  setTimeout(() => { modal.style.display = 'none'; }, 250);
});

document.getElementById('deleteConfirmModal')?.addEventListener('click', function(e) {
  if (e.target === this) {
    this.style.opacity = '0';
    this.firstElementChild.style.transform = 'scale(0.95)';
    setTimeout(() => { this.style.display = 'none'; }, 250);
  }
});
</script>
