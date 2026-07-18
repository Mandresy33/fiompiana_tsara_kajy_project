<div class="snew">

    <h2 class="snew__title">NOUVEAU MAGASIN</h2>

    <div class="snew__card">
        <?php if ($error): ?>
            <div class="snew__error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="/supplier/store/new">

            <div class="snew__field">
                <label class="snew__label">Nom du magasin</label>
                <input type="text" name="name" class="snew__input"
                       value="<?= htmlspecialchars($old['name'] ?? '') ?>" required>
            </div>

            <div class="snew__field">
                <label class="snew__label">Description</label>
                <textarea name="description" class="snew__textarea"
                          rows="4"><?= htmlspecialchars($old['description'] ?? '') ?></textarea>
            </div>

            <div class="snew__field">
                <label class="snew__label">Localisation</label>
                <input type="text" name="localisation" class="snew__input"
                       value="<?= htmlspecialchars($old['localisation'] ?? '') ?>">
            </div>

            <button type="submit" class="snew__btn">Creer</button>

        </form>
    </div>

</div>