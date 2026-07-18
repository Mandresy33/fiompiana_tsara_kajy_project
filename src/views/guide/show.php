<section class="section" aria-labelledby="training-heading">
    <p class="section__label"><?= htmlspecialchars($training['livestock_type_name']) ?></p>
    <h1 id="training-heading" class="section__title"><?= htmlspecialchars($training['title']) ?></h1>

    <div class="guide-article">
        <?= nl2br(htmlspecialchars($training['content'] ?? '')) ?>
    </div>

    <p style="margin-top:2rem;">
        <a href="/guide" class="hero__btn hero__btn--ghost">← Retour au guide</a>
    </p>
</section>

<style>
.guide-article{max-width:760px;line-height:1.7;color:#333;margin-top:1rem;}
</style>
