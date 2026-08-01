<section class="login">
    <div class="login__card">

        <h1 class="login__title">e-ompy</h1>
        <div class="login__title-line"></div>
        <p class="login__subtitle">Connectez-vous à votre compte</p>

        <?php if ($error): ?>
            <div class="login__error" role="alert">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form class="login__form" method="POST" action="/login" novalidate>

            <div>
                <label class="login__field-label" for="email">Adresse e-mail</label>
                <div class="login__field">
                    <span class="login__field-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path d="M3 7l9 6 9-6"/>
                        </svg>
                    </span>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="vous@exemple.com"
                        autocomplete="email"
                        required
                    >
                </div>
            </div>

            <div>
                <label class="login__field-label" for="password">Mot de passe</label>
                <div class="login__field">
                    <span class="login__field-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round">
                            <rect x="4" y="11" width="16" height="9" rx="2"/>
                            <path d="M8 11V7a4 4 0 018 0v4"/>
                        </svg>
                    </span>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="••••••••"
                        autocomplete="current-password"
                        required
                    >
                </div>
            </div>

            <button class="login__btn" type="submit">
                Se connecter
            </button>

        </form>

        <p class="login__register">
            Vous n'avez pas encore de compte ?
            <a href="/register">Créer un compte</a>
        </p>

    </div>
</section>
