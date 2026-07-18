<section class="section" aria-labelledby="guide-heading">
    <div class="section__header">
        <div>
            <p class="section__label">Module 6</p>
            <h1 id="guide-heading" class="section__title">Guide &amp; fiches de formation</h1>
        </div>
    </div>

    <div class="guide-filters">
        <a href="/guide" class="guide-filters__pill <?= !$currentType ? 'guide-filters__pill--active' : '' ?>">
            Tout
        </a>
        <?php foreach ($types as $t): ?>
            <a href="/guide?type=<?= (int)$t['id'] ?>"
               class="guide-filters__pill <?= $currentType == $t['id'] ? 'guide-filters__pill--active' : '' ?>">
                <?= htmlspecialchars($t['wording']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (empty($trainings)): ?>
        <p class="fm__empty" style="margin-top:1.5rem;">Aucune fiche disponible pour ce type d'élevage pour le moment.</p>
    <?php else: ?>
        <ul class="guide-grid" role="list">
            <?php foreach ($trainings as $t): ?>
                <li class="guide-card">
                    <span class="guide-card__type"><?= htmlspecialchars($t['livestock_type_name']) ?></span>
                    <h3 class="guide-card__title"><?= htmlspecialchars($t['title']) ?></h3>
                    <p class="guide-card__excerpt">
                        <?= htmlspecialchars(mb_strimwidth(strip_tags($t['content'] ?? ''), 0, 140, '…')) ?>
                    </p>
                    <a href="/guide/<?= (int)$t['id'] ?>" class="guide-card__link">Lire la fiche →</a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>

<style>
.guide-filters{display:flex;flex-wrap:wrap;gap:.6rem;margin:1.5rem 0 2rem;}
.guide-filters__pill{padding:.4rem 1rem;border-radius:999px;border:1px solid #d8cabb;
    color:#6b5a48;text-decoration:none;font-size:.9rem;transition:background .15s,color .15s;}
.guide-filters__pill--active,.guide-filters__pill:hover{background:#c8763a;border-color:#c8763a;color:#fff;}
.guide-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:1.25rem;list-style:none;padding:0;margin:0;}
.guide-card{border:1px solid #ece2d6;border-radius:14px;padding:1.25rem;background:#fff;display:flex;flex-direction:column;gap:.5rem;}
.guide-card__type{font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.03em;color:#c8763a;}
.guide-card__title{margin:0;font-size:1.1rem;}
.guide-card__excerpt{margin:0;color:#6b6b6b;font-size:.9rem;flex-grow:1;}
.guide-card__link{color:#c8763a;font-weight:600;text-decoration:none;}
.guide-card__link:hover{text-decoration:underline;}
</style>
