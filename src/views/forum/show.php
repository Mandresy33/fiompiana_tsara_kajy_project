<section class="section" aria-labelledby="forum-topic-heading">
    <p class="section__label">Discussion</p>
    <h1 id="forum-topic-heading" class="section__title"><?= htmlspecialchars($subject['title']) ?></h1>
    <p class="forum-card__meta" style="margin-top:.35rem;">
        Par <?= htmlspecialchars(($subject['firstname'] ?? '') . ' ' . ($subject['name'] ?? '')) ?>
    </p>

    <div class="forum-thread">
        <div class="forum-thread__header">
            <span class="forum-card__type">Sujet principal</span>
        </div>
        <div class="forum-post">
            <?= nl2br(htmlspecialchars($subject['content'] ?? '')) ?>
        </div>
    </div>

    <div class="forum-thread" style="margin-top:1.5rem;">
        <h3>Réponses</h3>
        <?php if (empty($responses)): ?>
            <p class="forum-empty">Aucune réponse pour l’instant. Soyez le premier à réagir.</p>
        <?php else: ?>
            <div class="forum-thread__list">
                <?php foreach ($responses as $response): ?>
                    <div class="forum-post">
                        <strong><?= htmlspecialchars(($response['firstname'] ?? '') . ' ' . ($response['name'] ?? '')) ?></strong>
                        <p><?= nl2br(htmlspecialchars($response['content'] ?? '')) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="forum-form" style="margin-top:1.5rem;">
        <?php if (!empty($_SESSION['user_id'])): ?>
            <form method="POST" action="/forum/<?= (int)$subject['id'] ?>/reply">
                <div class="forum-field">
                    <label class="forum-label" for="content">Ajouter une réponse</label>
                    <textarea id="content" name="content" class="forum-textarea" rows="4" required></textarea>
                </div>
                <div class="forum-actions">
                    <button type="submit" class="hero__btn hero__btn--primary">Publier</button>
                </div>
            </form>
        <?php else: ?>
            <div class="forum-callout">
                <p>Vous devez être connecté pour rédiger une réponse.</p>
                <a href="/login" class="hero__btn hero__btn--ghost">Se connecter</a>
            </div>
        <?php endif; ?>
    </div>

    <p style="margin-top:1.5rem;"><a href="/forum" class="hero__btn hero__btn--ghost">← Retour au forum</a></p>
</section>
