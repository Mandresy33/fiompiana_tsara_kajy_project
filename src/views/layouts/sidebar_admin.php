<aside class="fm-sidebar" style="background:#1e293b; color:#f8fafc;">

    <div class="fm-sidebar__brand" style="border-bottom:1px solid #334155; padding-bottom:1rem; margin-bottom:1rem;">
        <span class="fm-sidebar__label" style="color:#94a3b8;">Portail</span>
        <span class="fm-sidebar__title" style="color:#38bdf8;">Administration</span>
    </div>

    <nav class="fm-sidebar__nav">

        <a href="/admin/dashboard"
           class="fm-sidebar__item <?= ($active ?? '') === 'dashboard' ? 'fm-sidebar__item--active' : '' ?>" style="color:#f1f5f9;">
            <span class="fm-sidebar__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7"/>
                    <rect x="14" y="3" width="7" height="7"/>
                    <rect x="14" y="14" width="7" height="7"/>
                    <rect x="3" y="14" width="7" height="7"/>
                </svg>
            </span>
            <span class="fm-sidebar__label-text">Tableau de bord</span>
        </a>

        <a href="/admin/users"
           class="fm-sidebar__item <?= ($active ?? '') === 'users' ? 'fm-sidebar__item--active' : '' ?>" style="color:#f1f5f9;">
            <span class="fm-sidebar__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
            </span>
            <span class="fm-sidebar__label-text">Utilisateurs</span>
        </a>

        <a href="/admin/trainings"
           class="fm-sidebar__item <?= ($active ?? '') === 'trainings' ? 'fm-sidebar__item--active' : '' ?>" style="color:#f1f5f9;">
            <span class="fm-sidebar__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                </svg>
            </span>
            <span class="fm-sidebar__label-text">Formations & Guides</span>
        </a>

        <a href="/marketplace" class="fm-sidebar__item" style="color:#f1f5f9;">
            <span class="fm-sidebar__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                    <line x1="3" y1="6" x2="21" y2="6"/>
                    <path d="M16 10a4 4 0 0 1-8 0"/>
                </svg>
            </span>
            <span class="fm-sidebar__label-text">Marketplace</span>
        </a>

        <a href="/admin/market-prices"
           class="fm-sidebar__item <?= ($active ?? '') === 'market-prices' ? 'fm-sidebar__item--active' : '' ?>" style="color:#f1f5f9;">
            <span class="fm-sidebar__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="1" x2="12" y2="23"/>
                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                </svg>
            </span>
            <span class="fm-sidebar__label-text">Prix de référence (simulations)</span>
        </a>

        <div class="fm-sidebar__divider" style="border-top:1px solid #334155; margin:1rem 0;"></div>

        <a href="/" class="fm-sidebar__item" style="color:#f1f5f9;">
            <span class="fm-sidebar__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6"/>
                </svg>
            </span>
            <span class="fm-sidebar__label-text">Retour au site public</span>
        </a>

    </nav>
</aside>
