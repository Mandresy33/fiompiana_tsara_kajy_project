<div class="container">
    <header class="showHeader">
        <p>Magasin</p>
        <h1><?= htmlspecialchars($store['name']) ?></h1>
        <p class="localisation"><strong>Localisation:</strong> <?= htmlspecialchars($store['localisation']) ?></p>
        <p class="supplier"><strong>Fournisseur:</strong> <?= htmlspecialchars($store['supplier_firstname'] . ' ' . $store['supplier_name']) ?></p>
        <p class="contact"><strong>Contact:</strong> <a href="mailto:<?= htmlspecialchars($store['supplier_email']) ?>"><?= htmlspecialchars($store['supplier_email']) ?></a></p>
        <?php if (!empty($store['description'])): ?>
            <p class="description"><?= nl2br(htmlspecialchars($store['description'])) ?></p>
        <?php endif; ?>
    </header>

    <section aria-labelledby="store-products-heading" class="store-products">
        <div class="">
            <div>
                <h2 id="store-products-heading">Produits disponibles</h2>
                <p class="text-muted mb-0">Filtrer les produits par catégorie ou parcourir l’inventaire.</p>
            </div>
            <form action="/marketplace/show/<?= (int)$store['id'] ?>" method="GET" class="form-show" aria-label="Filtrer les produits par catégorie">
                <label for="category-filter" class="visually-hidden">Filtrer les produits par catégorie</label>
                <select id="category-filter" name="category" class="form-select" aria-label="Catégorie de produit">
                    <option value="">Toutes les catégories</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int)$category['id'] ?>" <?= $selectedCategory === (int)$category['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($category['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-outline-primary">Filtrer</button>
            </form>
        </div>

        <?php if (empty($products)): ?>
            <div class="alert-msg" role="status">Aucun produit disponible pour le moment dans ce magasin.</div>
        <?php else: ?>
            <div class="row">
                <div class="">
                    <div class="table-responsive">
                        <table class="table" id="products-table">
                            <caption>Liste des produits disponibles dans le magasin <?= htmlspecialchars($store['name']) ?>.</caption>
                            <thead class="product-table">
                                <tr>
                                    <th scope="col">Produit</th>
                                    <th scope="col">Catégorie</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Prix unitaire</th>
                                    <th scope="col">Stock</th>
                                    <th scope="col">Qté à ajouter</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($products as $product): ?>
                                    <tr data-product-id="<?= (int)$product['product_id'] ?>" data-name="<?= htmlspecialchars($product['product_name'], ENT_QUOTES) ?>" data-price="<?= (float)$product['unit_price'] ?>" data-stock="<?= (int)$product['quantity'] ?>">
                                        <td><?= htmlspecialchars($product['product_name']) ?></td>
                                        <td><?= htmlspecialchars($product['category_name']) ?></td>
                                        <td><?= htmlspecialchars($product['description'] ?? '—') ?></td>
                                        <td><?= number_format((float)$product['unit_price'], 0, ',', ' ') ?> Ar</td>
                                        <td><?= (int)$product['quantity'] ?></td>
                                        <td>
                                            <input type="number" min="1" max="<?= (int)$product['quantity'] ?>" value="1" class="form-control form-control-sm add-qty" aria-label="Quantité pour <?= htmlspecialchars($product['product_name']) ?>">
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-primary add-to-cart">Ajouter</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <aside class="aside-card">
                    <div class="card">
                        <div class="card-body">
                            <h3 class="card-title">Panier</h3>
                            <div id="cart-list" aria-live="polite">
                                <p class="text-muted">Aucun produit dans le panier.</p>
                            </div>
                            <div class="">
                                <p><strong>Total: </strong><span id="cart-total">0</span> Ar</p>
                                <button id="checkout" class="success-btn">Commander</button>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        <?php endif; ?>
    </section>

    <a href="/marketplace" class="return-btn">Retour aux magasins</a>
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
            cartList.innerHTML = '<p class="text-muted">Aucun produit dans le panier.</p>';
        } else {
            const ul = document.createElement('ul');
            ul.className = 'list-unstyled';
            cart.forEach(item => {
                const li = document.createElement('li');
                li.className = 'd-flex justify-content-between align-items-center mb-2';
                li.innerHTML = `<div><strong>${item.name}</strong><br><small class="text-muted">${item.quantity} × ${formatNumber(item.unit_price)} Ar</small></div><div><button class="btn btn-sm btn-outline-secondary decrease">−</button> <button class="btn btn-sm btn-outline-secondary increase">+</button> <button class="btn btn-sm btn-danger remove">×</button></div>`;
                // buttons handlers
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
            const tr = e.target.closest('tr');
            const productId = Number(tr.getAttribute('data-product-id'));
            const name = tr.getAttribute('data-name');
            const unit_price = Number(tr.getAttribute('data-price'));
            const stock = Number(tr.getAttribute('data-stock'));
            const qtyInput = tr.querySelector('.add-qty');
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
                const goLogin = confirm('Mila miditra amin\'ny kaonty ianao vao afaka manao ny commande. Hiditra ve ianao izao ?');
                if (goLogin) {
                    window.location.href = '/login';
                }
                return;
            }
            if (!res.ok) {
                alert(data.error || 'Erreur lors de la commande.');
                return;
            }
            // Success
            alert('Commande créée — ID: ' + data.order_id);
            window.location.href = '/marketplace/orders';
        } catch (err) {
            console.error(err);
            alert('Erreur réseau.');
        }
    });

    // Initial render
    renderCart();
})();
</script>
