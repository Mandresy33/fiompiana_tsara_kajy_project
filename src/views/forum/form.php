<section class="section" aria-labelledby="forum-new-heading">
    <div class="section__header">
        <div>
            <p class="section__label">Forum</p>
            <h1 id="forum-new-heading" class="section__title">Nouveau sujet</h1>
        </div>
    </div>

    <div class="forum-form">
        <?php if (!empty($error)): ?>
            <div class="forum-empty" style="margin-bottom:1rem; border-color:rgba(122,32,32,0.25); background:rgba(122,32,32,0.06);"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="/forum/new">
            <div class="forum-field">
                <label class="forum-label" for="title">Titre</label>
                <input id="title" name="title" class="forum-input" required value="<?= htmlspecialchars($subject['title'] ?? '') ?>">
            </div>
            <div class="forum-field">
                <label class="forum-label" for="tags">Tags</label>
                <input id="tags" name="tags" class="forum-input" value="<?= htmlspecialchars($subject['tags'] ?? '') ?>" placeholder="Santé, Finance, Technique...">
            </div>
            <div class="forum-field">
                <label class="forum-label" for="content">Contenu</label>
                <textarea id="content" name="content" class="forum-textarea" rows="6" required><?= htmlspecialchars($subject['content'] ?? '') ?></textarea>
            </div>
            <div class="forum-actions">
                <button type="submit" class="hero__btn hero__btn--primary">Publier</button>
                <a href="/forum" class="hero__btn hero__btn--ghost">Annuler</a>
            </div>
        </form>
    </div>
</section>
