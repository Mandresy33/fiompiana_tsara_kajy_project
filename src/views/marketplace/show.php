<div class="market-show">
    <header class="market-show__hero">
        <div class="market-show__hero-content">
            <span class="market-pill">Magasin en ligne</span>
            <h1><?= htmlspecialchars($store['name']) ?></h1>
            <p class="market-show__lead">Découvrez les produits disponibles chez ce fournisseur et passez votre commande en quelques clics.</p>
            <div class="market-show__meta">
                <div class="market-show__meta-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0116 0z"/><circle cx="12" cy="10" r="3"/>
                    </svg>
                    <?= htmlspecialchars($store['localisation']) ?>
                </div>
                <div class="market-show__meta-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/>
                    </svg>
                    <?= htmlspecialchars($store['supplier_firstname'] . ' ' . $store['supplier_name']) ?>
                </div>
                <div class="market-show__meta-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>
                    </svg>
                    <a href="mailto:<?= htmlspecialchars($store['supplier_email']) ?>"><?= htmlspecialchars($store['supplier_email']) ?></a>
                </div>
            </div>
            <?php if (!empty($store['description'])): ?>
                <p class="market-show__description"><?= nl2br(htmlspecialchars($store['description'])) ?></p>
            <?php endif; ?>
        </div>
        <div class="market-show__hero-card">
            <h3>À propos du fournisseur</h3>
            <p>Livraisons rapides, produits fiables et suivi simple. Commandez directement depuis cette boutique.</p>
            <a class="market-btn market-btn--ghost" href="mailto:<?= htmlspecialchars($store['supplier_email']) ?>">Contacter</a>
        </div>
    </header>

    <section aria-labelledby="store-products-heading" class="market-show__section">
        <div class="market-show__toolbar">
            <div>
                <h2 id="store-products-heading">Produits disponibles</h2>
                <p>Filtrez par catégorie ou parcourez l’inventaire selon vos besoins.</p>
            </div>
            <form action="/marketplace/show/<?= (int)$store['id'] ?>" method="GET" class="market-filter" aria-label="Filtrer les produits par catégorie">
                <label for="category-filter" class="visually-hidden">Filtrer les produits par catégorie</label>
                <select id="category-filter" name="category" class="market-select" aria-label="Catégorie de produit">
                    <option value="">Toutes les catégories</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int)$category['id'] ?>" <?= $selectedCategory === (int)$category['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($category['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="market-btn market-btn--ghost">Filtrer</button>
            </form>
        </div>

        <?php if (empty($products)): ?>
            <div class="market-empty" role="status">Aucun produit disponible pour le moment dans ce magasin.</div>
        <?php else: ?>
            <div class="market-show__content">
                <div class="market-product-grid">
                    <?php foreach ($products as $product): ?>
                        <article class="market-product-card"
                                 data-product-id="<?= (int)$product['product_id'] ?>"
                                 data-name="<?= htmlspecialchars($product['product_name'], ENT_QUOTES) ?>"
                                 data-price="<?= (float)$product['unit_price'] ?>"
                                 data-stock="<?= (int)$product['quantity'] ?>">
                            <div class="market-product-card__top">
                                <span class="market-pill market-pill--soft"><?= htmlspecialchars($product['category_name']) ?></span>
                                <span class="market-product-card__stock">Stock: <?= (int)$product['quantity'] ?></span>
                            </div>
                            <h3><?= htmlspecialchars($product['product_name']) ?></h3>
                            <p><?= htmlspecialchars($product['description'] ?? 'Produit disponible à la commande.') ?></p>
                            <div class="market-product-card__footer">
                                <div>
                                    <p class="market-product-card__price"><?= number_format((float)$product['unit_price'], 0, ',', ' ') ?> Ar</p>
                                    <span class="market-product-card__unit">Prix unitaire</span>
                                </div>
                                <div class="market-product-card__qty">
                                    <label for="qty-<?= (int)$product['product_id'] ?>">Qté</label>
                                    <input id="qty-<?= (int)$product['product_id'] ?>" type="number" min="1" max="<?= (int)$product['quantity'] ?>" value="1" class="market-qty-input" aria-label="Quantité pour <?= htmlspecialchars($product['product_name']) ?>">
                                </div>
                            </div>
                            <button class="market-btn market-btn--primary add-to-cart">Ajouter au panier</button>
                        </article>
                    <?php endforeach; ?>
                </div>

                <aside class="market-cart-card">
                    <div class="market-cart-card__header">
                        <h3>Panier</h3>
                        <span class="market-pill market-pill--soft">Commande</span>
                    </div>
                    <div id="cart-list" class="market-cart-list" aria-live="polite">
                        <p class="market-cart-empty">Aucun produit dans le panier.</p>
                    </div>
                    <div class="market-cart-card__summary">
                        <div class="market-cart-card__total">
                            <span>Total</span>
                            <strong><span id="cart-total">0</span> Ar</strong>
                        </div>
                        <button id="checkout" class="market-btn market-btn--primary market-btn--full">Commander</button>
                    </div>
                </aside>
            </div>
        <?php endif; ?>
    </section>

    <a href="/marketplace" class="market-back-link">← Retour aux magasins</a>
</div>

<script>
(() => {
    const storeId = <?= (int)$store['id'] ?>;
    const cart = new Map();

    function formatNumber(n) {
        return new Intl.NumberFormat('fr-FR').format(n);
    }

    function renderCart() {
        const cartList = document.getElementById('cart-list');
        cartList.innerHTML = '';
        let total = 0;
        if (cart.size === 0) {
            cartList.innerHTML = '<p class="market-cart-empty">Aucun produit dans le panier.</p>';
        } else {
            const ul = document.createElement('ul');
            ul.className = 'market-cart-items';
            cart.forEach(item => {
                const li = document.createElement('li');
                li.className = 'market-cart-item';
                li.innerHTML = `<div><strong>${item.name}</strong><br><small>${item.quantity} × ${formatNumber(item.unit_price)} Ar</small></div><div class="market-cart-item__actions"><button class="market-cart-btn decrease">−</button><button class="market-cart-btn increase">+</button><button class="market-cart-btn remove">×</button></div>`;
                li.querySelector('.decrease').addEventListener('click', () => updateQty(item.product_id, item.quantity - 1));
                li.querySelector('.increase').addEventListener('click', () => updateQty(item.product_id, item.quantity + 1));
                li.querySelector('.remove').addEventListener('click', () => { cart.delete(item.product_id); renderCart(); });
                ul.appendChild(li);
                total += item.quantity * item.unit_price;
            });
            cartList.appendChild(ul);
        }
        document.getElementById('cart-total').textContent = formatNumber(total);
    }

    function updateQty(productId, qty) {
        productId = Number(productId);
        qty = Number(qty);
        if (!cart.has(productId)) return;
        if (qty <= 0) { cart.delete(productId); renderCart(); return; }
        const item = cart.get(productId);
        const max = item.stock || 9999;
        if (qty > max) qty = max;
        item.quantity = qty;
        cart.set(productId, item);
        renderCart();
    }

    document.querySelectorAll('.add-to-cart').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const card = e.target.closest('.market-product-card');
            const productId = Number(card.getAttribute('data-product-id'));
            const name = card.getAttribute('data-name');
            const unit_price = Number(card.getAttribute('data-price'));
            const stock = Number(card.getAttribute('data-stock'));
            const qtyInput = card.querySelector('.market-qty-input');
            let qty = Number(qtyInput.value) || 1;
            if (qty < 1) qty = 1;
            if (qty > stock) qty = stock;

            if (cart.has(productId)) {
                const existing = cart.get(productId);
                existing.quantity = Math.min(existing.quantity + qty, stock);
                cart.set(productId, existing);
            } else {
                cart.set(productId, { product_id: productId, name, unit_price, quantity: qty, stock });
            }
            renderCart();
        });
    });

    document.getElementById('checkout').addEventListener('click', async () => {
        if (cart.size === 0) { alert('Le panier est vide.'); return; }
        const items = Array.from(cart.values()).map(i => ({ product_id: i.product_id, quantity: i.quantity, unit_price: i.unit_price }));

        try {
            const res = await fetch('/marketplace/order', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ store_id: storeId, items })
            });
            const data = await res.json();
            if (res.status === 401) {
                const goLogin = confirm('Vous devez être connecté(e) pour passer une commande. Souhaitez-vous vous connecter maintenant ?');
                if (goLogin) {
                    window.location.href = '/login';
                }
                return;
            }
            if (!res.ok) {
                alert(data.error || 'Erreur lors de la commande.');
                return;
            }
            alert('Commande créée — ID: ' + data.order_id);
            window.location.href = '/marketplace/orders';
        } catch (err) {
            console.error(err);
            alert('Erreur réseau.');
        }
    });

    renderCart();
})();
</script>
