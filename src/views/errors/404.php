<section class="error-page">
    <div class="error-page__inner">
        <p class="error-page__code">404</p>
        <h1 class="error-page__title">Oups, cette page est introuvable</h1>
        <p class="error-page__desc">
            <?= htmlspecialchars($message ?? "La page que vous recherchez n'existe pas ou a été déplacée.") ?>
        </p>
        <div class="error-page__actions">
            <a href="/" class="hero__btn hero__btn--primary">Retour à l'accueil</a>
            <a href="/marketplace" class="hero__btn hero__btn--ghost">Voir la Marketplace</a>
        </div>
    </div>
</section>

<style>
.error-page{display:flex;align-items:center;justify-content:center;min-height:60vh;padding:3rem 1.5rem;text-align:center;}
.error-page__inner{max-width:520px;}
.error-page__code{font-size:5rem;font-weight:800;line-height:1;margin:0;color:#c8763a;}
.error-page__title{font-size:1.6rem;margin:.5rem 0 1rem;}
.error-page__desc{color:#6b6b6b;margin-bottom:2rem;}
.error-page__actions{display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;}
</style>
