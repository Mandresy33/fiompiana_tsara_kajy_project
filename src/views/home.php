<section class="hero">
    <h1 class="hero__title"><?= htmlspecialchars($title) ?></h1>
    <p class="hero__subtitle"><?= htmlspecialchars($subtitle) ?></p>
    <a href="/contact" class="btn btn--primary">Commencer</a>
</section>

<section class="features">
    <?php foreach ($features as $feature): ?>
    <div class="feature-card">
        <span class="feature-card__icon"><?= $feature['icon'] ?></span>
        <h3 class="feature-card__title"><?= htmlspecialchars($feature['title']) ?></h3>
        <p class="feature-card__desc"><?= htmlspecialchars($feature['desc']) ?></p>
    </div>
    <?php endforeach; ?>
</section>