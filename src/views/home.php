<section class="hero">
    <div class="hero__photo">
        <img src="assets/images/heroImage.png" alt="heroImage" class="hero__img">
        <div class="hero__photo-overlay"></div>
    </div>
    <div class="hero__text">
        <span class="hero__badge">fiompiana tsara kajy</span>
        <h1 class="hero__title"><?= htmlspecialchars($title) ?></h1>
        <p class="hero__subtitle"><?= htmlspecialchars($subtitle) ?></p>
        <p class="hero__description"><?= htmlspecialchars($description) ?></p>
        <div class="hero__actions">
            <a href="/register" class="hero__btn hero__btn--primary">Hanomboka</a>
            <a href="/marketplace" class="hero__btn hero__btn--ghost">Hijery ny Marketplace</a>
            <a href="/about"    class="hero__btn hero__btn--ghost">Ahalala bebe kokoa</a>
        </div>
    </div>
</section>