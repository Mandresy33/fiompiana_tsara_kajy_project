<aside class="fm-sidebar">

    <div class="fm-sidebar__brand">
        <span class="fm-sidebar__label">Espace</span>
        <span class="fm-sidebar__title">Client</span>
    </div>

    <nav class="fm-sidebar__nav">

        <a href="/client/demands"
           class="fm-sidebar__item <?= ($active ?? '') === 'demands' ? 'fm-sidebar__item--active' : '' ?>">
            <span class="fm-sidebar__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>
                </svg>
            </span>
            <span class="fm-sidebar__label-text">Mes demandes</span>
        </a>

        <a href="/client/demands/new"
           class="fm-sidebar__item <?= ($active ?? '') === 'new_demand' ? 'fm-sidebar__item--active' : '' ?>">
            <span class="fm-sidebar__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
            </span>
            <span class="fm-sidebar__label-text">Nouvelle demande</span>
        </a>

        <a href="/marketplace"
           class="fm-sidebar__item <?= ($active ?? '') === 'marketplace' ? 'fm-sidebar__item--active' : '' ?>">
            <span class="fm-sidebar__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 2 3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                    <line x1="3" y1="6" x2="21" y2="6"/>
                    <path d="M16 10a4 4 0 01-8 0"/>
                </svg>
            </span>
            <span class="fm-sidebar__label-text">Marketplace</span>
        </a>

        <a href="/guide"
           class="fm-sidebar__item <?= ($active ?? '') === 'guide' ? 'fm-sidebar__item--active' : '' ?>">
            <span class="fm-sidebar__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19.5A2.5 2.5 0 016.5 17H20"/>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/>
                </svg>
            </span>
            <span class="fm-sidebar__label-text">Guide</span>
        </a>

        <div class="fm-sidebar__divider"></div>

        <a href="/welcome" class="fm-sidebar__item">
            <span class="fm-sidebar__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6"/>
                </svg>
            </span>
            <span class="fm-sidebar__label-text">Accueil</span>
        </a>

    </nav>
</aside>
