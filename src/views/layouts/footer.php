</main>
<footer class="footer">
    <div class="footer__top">

        <div class="footer__brand">
            <a class="footer__logo" href="/">e-ompy</a>
            <span class="footer__tagline">Élevage & Agriculture performant et moderne</span>
        </div>

        <div class="footer__cols">

            <div class="footer__col">
                <h4 class="footer__col-title">Liens rapides</h4>
                <ul>
                    <li><a href="/">Accueil</a></li>
                    <li><a href="/about">À propos</a></li>
                    <li><a href="/project">Fiompiana Tsara Kajy</a></li>
                    <li><a href="/marketplace">Marketplace</a></li>
                    <li><a href="/guide">Guide</a></li>
                    <li><a href="/forum">Forum</a></li>
                    <li><a href="/login">Connexion</a></li>
                </ul>
            </div>

            <div class="footer__col">
                <h4 class="footer__col-title">Élevages</h4>
                <ul>
                    <li><a href="/guide">Bovin</a></li>
                    <li><a href="/guide">Volaille</a></li>
                    <li><a href="/guide">Porcin</a></li>
                    <li><a href="/guide">Aquaculture</a></li>
                </ul>
            </div>

            <div class="footer__col">
                <h4 class="footer__col-title">Contact</h4>
                <ul class="footer__contact">
                    <li><img src="/assets/images/icon/mail.svg" alt=""> contact@eompy.mg</li>
                    <li><img src="/assets/images/icon/phone.svg" alt=""> +261 34 00 000 00</li>
                    <li><img src="/assets/images/icon/map-pin.png" alt="">Antananarivo, Madagascar</li>
                </ul>
            </div>

        </div>
    </div>

    <div class="footer__bottom">
        <span class="footer__copy">
            &copy; <?= date('Y') ?> e-ompy — Tous droits réservés
        </span>
        <div class="footer__legal">
            <a href="#">Politique de confidentialité</a>
            <a href="#">Conditions d'utilisation</a>
        </div>
    </div>
</footer>
<script>
    const burger   = document.getElementById('burger');
    const navLinks = document.getElementById('navLinks');

    if (burger && navLinks) {
        burger.addEventListener('click', () => {
            burger.classList.toggle('open');
            navLinks.classList.toggle('open');
        });

        navLinks.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                burger.classList.remove('open');
                navLinks.classList.remove('open');
            });
        });
    }
</script>
<script src="/assets/js/logout_modal.js"></script>
</body>
</html>