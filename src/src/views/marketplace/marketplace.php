<div class="container mt-4">
    <header class="mb-4">
        <h1>Découvrir les magasins</h1>
        <p class="text-muted">Parcourez les magasins ouverts et trouvez les produits disponibles près de chez vous.</p>
    </header>

    <form action="/marketplace/search" method="GET" class="market-form" aria-labelledby="marketplace-search-label">
        <div class="input-group">
            <label id="marketplace-search-label" class="visually-hidden" for="marketplace-search">Rechercher un magasin</label>
            <input id="marketplace-search" type="text" name="q" class="form-control" placeholder="Rechercher un magasin, localisation..." value="<?= htmlspecialchars($query ?? '') ?>">
            <button type="submit" class="search-btn">Rechercher</button>
        </div>
    </form>

    <?php if (empty($stores)): ?>
        <div class="alert alert-info" role="status">Aucun magasin trouvé.</div>
    <?php else: ?>
        <section aria-labelledby="store-list-heading">
            <h2 id="store-list-heading" class="visually-hidden">Résultats de recherche des magasins</h2>
            <div class="row">
                <?php foreach ($stores as $store): ?>
                    <article class="specific-market" role="listitem">
                        <div class="card">
                            <div class="card-body">
                                <h3 class="card-title"><?= htmlspecialchars($store['name']) ?></h3>
                                <p class="card-text"><?= nl2br(htmlspecialchars(substr($store['description'] ?? '', 0, 150))) ?>...</p>
                                <div class="market-info">
                                    <p class="localisation"><?= htmlspecialchars($store['localisation']) ?></p>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <small class="text-muted">
                                            Par <?= htmlspecialchars($store['supplier_firstname'] . ' ' . $store['supplier_name']) ?>
                                        </small>
                                        <span class="product-count" title="<?= (int)$store['product_count'] ?> produits disponibles"><?= (int)$store['product_count'] ?> produits</span>
                                    </div>
                                    <a href="/marketplace/show/<?= (int)$store['id'] ?>" class="see btn btn-primary w-100">Voir le magasin</a>

                                </div>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</div>

<style>
.visually-hidden {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border: 0;
}
</style>