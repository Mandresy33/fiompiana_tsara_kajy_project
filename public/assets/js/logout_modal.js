document.addEventListener('DOMContentLoaded', () => {
    // Create logout modal element if not exists
    let modal = document.getElementById('logoutConfirmModal');
    if (!modal) {
        modal = document.createElement('div');
        modal.id = 'logoutConfirmModal';
        modal.style.cssText = 'display:none; position:fixed; inset:0; background:rgba(15, 23, 42, 0.65); backdrop-filter:blur(4px); z-index:99999; align-items:center; justify-content:center; opacity:0; transition:opacity 0.25s ease;';
        modal.innerHTML = `
            <div style="background:#ffffff; border-radius:16px; padding:2rem; width:90%; max-width:420px; box-shadow:0 25px 50px -12px rgba(0,0,0,0.25); text-align:center; transform:scale(0.95); transition:transform 0.25s ease;">
                <div style="width:56px; height:56px; background:#fee2e2; color:#dc2626; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 1.25rem;">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                </div>
                <h3 style="margin:0 0 0.5rem; font-size:1.25rem; font-weight:700; color:#1e293b; font-family:system-ui,-apple-system,sans-serif;">Déconnexion</h3>
                <p style="margin:0 0 1.5rem; color:#64748b; font-size:0.95rem; line-height:1.5;">Êtes-vous sûr de vouloir vous déconnecter de votre compte ?</p>
                <div style="display:flex; gap:0.75rem; justify-content:center;">
                    <button id="cancelLogoutBtn" style="flex:1; padding:0.75rem 1rem; border:1px solid #cbd5e1; background:#f8fafc; color:#475569; border-radius:8px; font-weight:600; font-size:0.9rem; cursor:pointer; transition:background 0.2s;">
                        Annuler
                    </button>
                    <a id="confirmLogoutBtn" href="/logout" data-confirmed="true" style="flex:1; padding:0.75rem 1rem; background:#dc2626; color:#ffffff; border-radius:8px; font-weight:600; font-size:0.9rem; text-decoration:none; display:inline-block; transition:background 0.2s;">
                        Se déconnecter
                    </a>
                </div>
            </div>
        `;
        document.body.appendChild(modal);
    }

    const cancelBtn = document.getElementById('cancelLogoutBtn');
    const confirmBtn = document.getElementById('confirmLogoutBtn');

    function closeModal() {
        modal.style.opacity = '0';
        const card = modal.firstElementChild;
        if (card) card.style.transform = 'scale(0.95)';
        setTimeout(() => { modal.style.display = 'none'; }, 250);
    }

    function openModal(targetUrl) {
        if (targetUrl) confirmBtn.href = targetUrl;
        modal.style.display = 'flex';
        setTimeout(() => {
            modal.style.opacity = '1';
            const card = modal.firstElementChild;
            if (card) card.style.transform = 'scale(1)';
        }, 10);
    }

    cancelBtn?.addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });

    // Intercept clicks on links pointing to /logout
    document.body.addEventListener('click', (e) => {
        const logoutLink = e.target.closest('a[href*="/logout"]');
        if (logoutLink && !logoutLink.dataset.confirmed) {
            e.preventDefault();
            openModal(logoutLink.href);
        }
    });
});
