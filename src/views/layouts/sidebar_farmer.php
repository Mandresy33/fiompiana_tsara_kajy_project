<aside class="fm-sidebar">

    <div class="fm-sidebar__brand">
        <span class="fm-sidebar__label">Espace</span>
        <span class="fm-sidebar__title">Éleveur</span>
    </div>

    <nav class="fm-sidebar__nav">

        <a href="/farmer/projects"
           class="fm-sidebar__item <?= ($active ?? '') === 'projects' ? 'fm-sidebar__item--active' : '' ?>">
            <span class="fm-sidebar__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                    <rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/>
                </svg>
            </span>
            <span class="fm-sidebar__label-text">Mes projets</span>
        </a>

        <a href="/farmer/projects/new"
           class="fm-sidebar__item <?= ($active ?? '') === 'new_project' ? 'fm-sidebar__item--active' : '' ?>">
            <span class="fm-sidebar__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
            </span>
            <span class="fm-sidebar__label-text">Nouveau projet</span>
        </a>

        <a href="/farmer/alerts"
           class="fm-sidebar__item <?= ($active ?? '') === 'alerts' ? 'fm-sidebar__item--active' : '' ?>">
            <span class="fm-sidebar__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 8a6 6 0 00-12 0c0 7-3 9-3 9h18s-3-2-3-9"/>
                    <path d="M13.73 21a2 2 0 01-3.46 0"/>
                </svg>
            </span>
            <span class="fm-sidebar__label-text">Alertes</span>
            <?php if (!empty($unread_alerts)): ?>
                <span class="fm-sidebar__badge"><?= (int)$unread_alerts ?></span>
            <?php endif; ?>
        </a>

        <a href="/farmer/history"
           class="fm-sidebar__item <?= ($active ?? '') === 'history' ? 'fm-sidebar__item--active' : '' ?>">
            <span class="fm-sidebar__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 16 14"/>
                </svg>
            </span>
            <span class="fm-sidebar__label-text">Historique</span>
        </a>

        <a href="/farmer/demands"
           class="fm-sidebar__item <?= ($active ?? '') === 'demands' ? 'fm-sidebar__item--active' : '' ?>">
            <span class="fm-sidebar__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>
                </svg>
            </span>
            <span class="fm-sidebar__label-text">Demandes clients</span>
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

        <div class="fm-sidebar__divider"></div>

        <div class="fm-sidebar__divider"></div>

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
