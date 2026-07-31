<div class="market-list">
    <header class="market-list__header">
        <span class="market-pill">Marketplace</span>
        <h1>Découvrir les magasins</h1>
        <p class="market-list__lead">
            Parcourez les magasins ouverts et trouvez les produits disponibles près de chez vous.
        </p>
    </header>

    <form action="/marketplace/search" method="GET" class="market-form" aria-labelledby="marketplace-search-label">
        <div class="input-group">
            <label id="marketplace-search-label" class="visually-hidden" for="marketplace-search">Rechercher un magasin</label>
            <input id="marketplace-search" type="text" name="q" class="form-control"
                   placeholder="Rechercher un magasin, une localisation..."
                   value="<?= htmlspecialchars($query ?? '') ?>">
            <button type="submit" class="search-btn">Rechercher</button>
        </div>
    </form>

    <?php if (empty($stores)): ?>
        <div class="market-empty" role="status">Aucun magasin trouvé.</div>
    <?php else: ?>
        <section aria-labelledby="store-list-heading">
            <h2 id="store-list-heading" class="visually-hidden">Résultats de recherche des magasins</h2>
            <div class="market-store-grid">
                <?php foreach ($stores as $store): ?>
                    <article class="market-store-card">
                        <h3 class="market-store-card__title"><?= htmlspecialchars($store['name']) ?></h3>
                        <p class="market-store-card__desc">
                            <?= htmlspecialchars(mb_strimwidth($store['description'] ?? '', 0, 140, '…')) ?>
                        </p>
                        <p class="market-store-card__loc"><?= htmlspecialchars($store['localisation']) ?></p>
                        <div class="market-store-card__footer">
                            <span class="market-store-card__by">
                                Par <?= htmlspecialchars($store['supplier_firstname'] . ' ' . $store['supplier_name']) ?>
                            </span>
                            <span class="market-store-card__count" title="<?= (int)$store['product_count'] ?> produits disponibles">
                                <?= (int)$store['product_count'] ?> produits
                            </span>
                        </div>
                        <a href="/marketplace/show/<?= (int)$store['id'] ?>" class="market-btn market-btn--primary market-btn--full">
                            Voir le magasin
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</div>
