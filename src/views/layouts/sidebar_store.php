<aside class="sidebar">

    <div class="sidebar__store-name">
        <span class="sidebar__store-label">Magasin</span>
        <span class="sidebar__store-title"><?= htmlspecialchars($store['name']) ?></span>
    </div>

    <nav class="sidebar__nav">

        <a href="/store/<?= $store['id'] ?>"
           class="sidebar__item <?= ($active ?? '') === 'dashboard' ? 'sidebar__item--active' : '' ?>">
            <span class="sidebar__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                    <rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/>
                </svg>
            </span>
            <span class="sidebar__label">Tableau de bord</span>
        </a>

        <a href="/store/<?= $store['id'] ?>/products"
           class="sidebar__item <?= ($active ?? '') === 'products' ? 'sidebar__item--active' : '' ?>">
            <span class="sidebar__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 7H4a2 2 0 00-2 2v10a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2z"/>
                    <path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16"/>
                </svg>
            </span>
            <span class="sidebar__label">Produits</span>
        </a>

        <a href="/store/<?= $store['id'] ?>/stocks"
           class="sidebar__item <?= ($active ?? '') === 'stocks' ? 'sidebar__item--active' : '' ?>">
            <span class="sidebar__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                    <path d="M2 17l10 5 10-5"/>
                    <path d="M2 12l10 5 10-5"/>
                </svg>
            </span>
            <span class="sidebar__label">Stocks</span>
        </a>

        <a href="/store/<?= $store['id'] ?>/orders"
           class="sidebar__item <?= ($active ?? '') === 'orders' ? 'sidebar__item--active' : '' ?>">
            <span class="sidebar__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 2 3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                    <line x1="3" y1="6" x2="21" y2="6"/>
                    <path d="M16 10a4 4 0 01-8 0"/>
                </svg>
            </span>
            <span class="sidebar__label">Commandes</span>
        </a>

        <a href="/store/<?= $store['id'] ?>/clients"
           class="sidebar__item <?= ($active ?? '') === 'clients' ? 'sidebar__item--active' : '' ?>">
            <span class="sidebar__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 00-3-3.87"/>
                    <path d="M16 3.13a4 4 0 010 7.75"/>
                </svg>
            </span>
            <span class="sidebar__label">Clients</span>
        </a>

        <a href="/marketplace/show/<?= $store['id'] ?>" class="sidebar__item" target="_blank" rel="noopener"
           title="Ouvrir la vitrine publique de ce magasin dans un nouvel onglet">
            <span class="sidebar__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 2 3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                    <line x1="3" y1="6" x2="21" y2="6"/>
                    <path d="M16 10a4 4 0 01-8 0"/>
                </svg>
            </span>
            <span class="sidebar__label">Voir sur la Marketplace</span>
        </a>

        <div class="sidebar__divider"></div>

        <a href="/supplier/dashboard" class="sidebar__item">
            <span class="sidebar__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6"/>
                </svg>
            </span>
            <span class="sidebar__label">Mes magasins</span>
        </a>

    </nav>
</aside>