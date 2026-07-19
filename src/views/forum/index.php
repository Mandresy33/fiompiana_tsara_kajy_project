<section class="section" aria-labelledby="forum-heading">
    <div class="section__header">
        <div>
            <p class="section__label">Module 6</p>
            <h1 id="forum-heading" class="section__title">Forum communautaire</h1>
            <p class="section__subtitle">Échangez avec d’autres éleveurs sur les bonnes pratiques, les marchés et les défis du quotidien.</p>
        </div>
        <a href="<?= !empty($_SESSION['user_id']) ? '/forum/new' : '/login' ?>" class="hero__btn hero__btn--primary">+ Nouveau sujet</a>
    </div>

    <?php if (empty($_SESSION['user_id'])): ?>
        <div class="forum-callout">
            <p>Connectez-vous pour publier un nouveau sujet ou répondre aux discussions.</p>
            <a href="/login" class="hero__btn hero__btn--ghost">Se connecter</a>
        </div>
    <?php endif; ?>

    <div class="forum-filters">
        <?php foreach ($categories as $category): ?>
            <span class="forum-pill"><?= htmlspecialchars($category['name']) ?></span>
        <?php endforeach; ?>
    </div>

    <?php if (empty($subjects)): ?>
        <p class="forum-empty">Aucun sujet n’a encore été publié.</p>
    <?php else: ?>
        <ul class="forum-list" role="list">
            <?php foreach ($subjects as $subject): ?>
                <li class="forum-card">
                    <span class="forum-card__type"><?= htmlspecialchars($subject['tags'] ?: 'Discussion') ?></span>
                    <h3 class="forum-card__title"><?= htmlspecialchars($subject['title']) ?></h3>
                    <p class="forum-card__excerpt">
                        <?= htmlspecialchars(mb_strimwidth($subject['content'] ?? '', 0, 140, '…')) ?>
                    </p>
                    <p class="forum-card__meta">
                        Par <?= htmlspecialchars(($subject['firstname'] ?? '') . ' ' . ($subject['name'] ?? '')) ?>
                    </p>
                    <a href="/forum/<?= (int)$subject['id'] ?>" class="forum-card__link">Ouvrir la discussion →</a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
