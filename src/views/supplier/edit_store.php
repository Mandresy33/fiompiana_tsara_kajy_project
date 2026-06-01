<div class="snew">

    <h2 class="snew__title">MODIFIER LE MAGASIN</h2>

    <div class="snew__card">
        <?php if ($error): ?>
            <div class="snew__error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="/supplier/store/<?= $store['id'] ?>/edit">

            <div class="snew__field">
                <label class="snew__label">Nom du magasin</label>
                <input type="text" name="name" class="snew__input"
                       value="<?= htmlspecialchars($store['name'] ?? '') ?>" required>
            </div>

            <div class="snew__field">
                <label class="snew__label">Description</label>
                <textarea name="description" class="snew__textarea"
                          rows="4"><?= htmlspecialchars($store['description'] ?? '') ?></textarea>
            </div>

            <div class="snew__field">
                <label class="snew__label">Localisation</label>
                <input type="text" name="localisation" class="snew__input"
                       value="<?= htmlspecialchars($store['localisation'] ?? '') ?>">
            </div>

            <button type="submit" class="snew__btn">Enregistrer</button>
            <a href="/supplier/dashboard" class="snew__btn"
               style="display:block;text-align:center;margin-top:10px;
                      background:#888;text-decoration:none;padding:14px;
                      border-radius:14px;color:#fff;font-weight:700;">
                Annuler
            </a>

        </form>
    </div>

</div>