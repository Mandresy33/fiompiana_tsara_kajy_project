<?php
// Petite pop-up de bienvenue affichée juste après une inscription réussie.
$accountInfo = [
    'farmer'   => ['label' => 'Éleveur',      'icon' => '🌾', 'url' => '/farmer/projects', 'tip' => 'Créez votre premier projet d\'élevage et lancez une simulation de rentabilité.'],
    'client'   => ['label' => 'Client',       'icon' => '🛒', 'url' => '/client/demands',  'tip' => 'Publiez votre première demande d\'achat pour être mis en relation avec des éleveurs.'],
    'supplier' => ['label' => 'Fournisseur',  'icon' => '📦', 'url' => '/supplier/dashboard', 'tip' => 'Créez votre premier magasin pour commencer à vendre sur la Marketplace.'],
];
$info = $accountInfo[$account_type ?? ''] ?? ['label' => 'Utilisateur', 'icon' => '👤', 'url' => '/marketplace', 'tip' => 'Découvrez la Marketplace pour commencer.'];
?>
<div class="popup-overlay">
  <div class="popup-card">

    <div class="popup-card__icon">
      <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
        <polyline points="22 4 12 14.01 9 11.01"></polyline>
      </svg>
    </div>

    <span class="popup-card__badge">Compte créé avec succès</span>

    <h1 class="popup-card__title">Bienvenue, <?= htmlspecialchars($firstname) ?> !</h1>

    <span class="popup-card__role"><?= $info['icon'] ?> Compte <?= htmlspecialchars($info['label']) ?></span>

    <p class="popup-card__text">
      Votre compte sur <strong>e-ompy</strong> est prêt. <?= htmlspecialchars($info['tip']) ?>
    </p>

    <div class="popup-card__actions">
      <a href="/login" class="popup-card__btn popup-card__btn--primary">Se connecter à mon compte</a>
      <a href="/marketplace" class="popup-card__btn popup-card__btn--ghost">Découvrir la Marketplace</a>
    </div>

  </div>
</div>

<style>
.popup-overlay{
  position:fixed; inset:0; background:rgba(15,23,42,0.55); backdrop-filter:blur(4px);
  display:flex; align-items:center; justify-content:center; z-index:9999;
  padding:1.5rem; animation:popupFadeIn .25s ease-out;
}
.popup-card{
  background:#ffffff; border-radius:20px; box-shadow:0 25px 50px -12px rgba(0,0,0,0.35);
  padding:2.5rem 2rem; text-align:center; max-width:420px; width:100%;
  border:1px solid #f1f5f9; animation:popupSlideUp .35s ease-out;
}
.popup-card__icon{
  width:64px; height:64px; background:#dcfce7; color:#16a34a; border-radius:50%;
  display:flex; align-items:center; justify-content:center; margin:0 auto 1.25rem;
  box-shadow:0 10px 15px -3px rgba(22,163,74,0.25);
}
.popup-card__badge{
  display:inline-block; padding:0.3rem 0.8rem; background:#f0fdf4; color:#15803d;
  border-radius:9999px; font-size:0.8rem; font-weight:600; margin-bottom:0.65rem;
}
.popup-card__title{
  font-size:1.5rem; font-weight:800; color:#0f172a; margin:0 0 0.5rem;
  font-family:system-ui,-apple-system,sans-serif;
}
.popup-card__role{
  display:inline-block; font-size:0.85rem; font-weight:600; color:#475569;
  background:#f1f5f9; padding:0.25rem 0.7rem; border-radius:9999px; margin-bottom:1rem;
}
.popup-card__text{ color:#64748b; font-size:0.9rem; line-height:1.6; margin:0 0 1.75rem; }
.popup-card__actions{ display:flex; flex-direction:column; gap:0.75rem; }
.popup-card__btn{
  display:inline-block; padding:0.85rem 1.5rem; border-radius:10px; font-weight:700;
  text-decoration:none; transition:transform 0.15s ease, filter 0.15s ease;
}
.popup-card__btn--primary{ background:#16a34a; color:#fff; box-shadow:0 4px 12px rgba(22,163,74,0.3); }
.popup-card__btn--primary:hover{ filter:brightness(1.05); transform:translateY(-1px); }
.popup-card__btn--ghost{ background:#f8fafc; color:#475569; border:1px solid #cbd5e1; }
.popup-card__btn--ghost:hover{ background:#f1f5f9; }

@keyframes popupFadeIn{ from{opacity:0;} to{opacity:1;} }
@keyframes popupSlideUp{ from{opacity:0; transform:translateY(24px) scale(0.97);} to{opacity:1; transform:translateY(0) scale(1);} }
</style>
