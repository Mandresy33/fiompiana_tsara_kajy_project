<?php
// src/views/client/demand_show.php
// Variable : $demand
?>
<div class="fm">
  <div class="fm__head">
    <div>
      <p class="fm__eyebrow">Espace Client — E-vidy</p>
      <h2 class="fm__pagetitle"><?= htmlspecialchars($demand['product_name']) ?></h2>
    </div>
    <a href="/client/demands" class="fm__back">← Mes demandes</a>
  </div>

  <div class="fm__panel fm__panel--form" style="background:#fff; padding:2rem; border-radius:12px; border:1px solid #e5e7eb; max-width:640px;">

    <div style="display:flex; align-items:center; gap:1rem; margin-bottom:1.5rem; padding-bottom:1.5rem; border-bottom:1px solid #f1f5f9;">
      <div style="width:56px; height:56px; background:#dcfce7; color:#15803d; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.5rem;">🌾</div>
      <div>
        <h3 style="margin:0; font-size:1.15rem; font-weight:700; color:#111827;"><?= htmlspecialchars($demand['product_name']) ?></h3>
        <span style="background:#dcfce7; color:#15803d; padding:0.2rem 0.6rem; border-radius:9999px; font-size:0.82rem; font-weight:600;"><?= htmlspecialchars($demand['category_name']) ?></span>
      </div>
      <div style="margin-left:auto;">
        <span class="fm__badge <?= $demand['isAvailable'] ? 'fm__badge--in_progress' : 'fm__badge--finished' ?>">
          <?= $demand['isAvailable'] ? 'Ouverte — visible par les éleveurs' : 'Prise en charge par un éleveur' ?>
        </span>
      </div>
    </div>

    <table class="fm__table">
      <tbody>
        <tr><td class="fm__table-name">Catégorie</td><td><?= htmlspecialchars($demand['category_name']) ?></td></tr>
        <tr><td class="fm__table-name">Quantité souhaitée</td><td><strong><?= (float)$demand['quantity'] ?></strong></td></tr>
        <tr><td class="fm__table-name">Prix proposé / unité</td>
            <td><strong><?= number_format((float)$demand['unit_price'], 0, ',', ' ') ?> Ar</strong></td></tr>
        <tr><td class="fm__table-name">Statut</td>
            <td>
              <span class="fm__badge <?= $demand['isAvailable'] ? 'fm__badge--in_progress' : 'fm__badge--finished' ?>">
                <?= $demand['isAvailable'] ? 'Ouverte' : 'Prise en charge' ?>
              </span>
            </td></tr>
      </tbody>
    </table>

    <?php if ($demand['isAvailable']): ?>
      <div class="fm__form-actions" style="margin-top:1.5rem; display:flex; gap:1rem;">
        <a href="/client/demands/<?= (int)$demand['id'] ?>/edit" class="fm__cta">Modifier</a>
        <button type="button" class="fm__btn-ghost"
                onclick="document.getElementById('deleteModal').style.display='flex'; setTimeout(()=>{ document.getElementById('deleteModal').style.opacity='1'; document.getElementById('deleteModal').firstElementChild.style.transform='scale(1)'; },10);"
                style="background:#fee2e2; color:#dc2626; border:1px solid #fca5a5;">
          Retirer la demande
        </button>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Modale suppression -->
<div id="deleteModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.65); backdrop-filter:blur(4px); z-index:99999; align-items:center; justify-content:center; opacity:0; transition:opacity 0.25s ease;">
  <div style="background:#fff; border-radius:16px; padding:2rem; width:90%; max-width:400px; box-shadow:0 25px 50px -12px rgba(0,0,0,0.2); text-align:center; transform:scale(0.95); transition:transform 0.25s ease;">
    <div style="width:52px;height:52px;background:#fee2e2;color:#dc2626;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
      <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <polyline points="3 6 5 6 21 6"></polyline>
        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"></path>
      </svg>
    </div>
    <h3 style="margin:0 0 0.5rem; font-size:1.1rem; font-weight:700; color:#1e293b;">Retirer cette demande ?</h3>
    <p style="margin:0 0 1.5rem; color:#64748b; font-size:0.9rem;">Cette action est irréversible. La demande sera retirée et ne sera plus visible par les éleveurs.</p>
    <div style="display:flex; gap:0.75rem; justify-content:center;">
      <button onclick="document.getElementById('deleteModal').style.opacity='0'; document.getElementById('deleteModal').firstElementChild.style.transform='scale(0.95)'; setTimeout(()=>{ document.getElementById('deleteModal').style.display='none'; },250);"
              style="flex:1; padding:0.7rem; border:1px solid #cbd5e1; background:#f8fafc; color:#475569; border-radius:8px; font-weight:600; cursor:pointer;">
        Annuler
      </button>
      <form method="POST" action="/client/demands/<?= (int)$demand['id'] ?>/delete" style="flex:1;">
        <button type="submit" style="width:100%; padding:0.7rem; background:#dc2626; color:#fff; border:none; border-radius:8px; font-weight:600; cursor:pointer;">
          Retirer
        </button>
      </form>
    </div>
  </div>
</div>
