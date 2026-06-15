<section class="login">
    <div class="login__card">

        <h1 class="login__title">e-ompy</h1>
        <div class="login__title-line"></div>

        <?php if ($error): ?>
            <div class="login__error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form class="login__form" method="POST" action="/login">

            <div class="login__field">
                <span class="login__icon"><img src="assets/images/icon/mail1.svg" alt="Mail"></span>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="adiresy mailaka"
                    required
                >
            </div>

            <div class="login__field">
                <span class="login__icon"><img src="assets/images/icon/lock.png" alt="Password"></span>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Teny miafina"
                    required
                >
            </div>

            <button class="login__btn" type="submit">
                Hiditra
            </button>

        </form>

        <p class="login__register">
            Tsy mbola manana kaonty ?
            <a href="/register">Hamorona</a>
        </p>

    </div>
</section>