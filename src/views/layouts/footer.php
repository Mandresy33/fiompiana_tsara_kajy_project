</main>
<footer class="footer">
    <div class="footer__top">

        <div class="footer__brand">
            <a class="footer__logo" href="/">e-ompy</a>
            <span class="footer__tagline">Tantsaha miavaka sy mahomby</span>
        </div>

        <div class="footer__cols">

            <div class="footer__col">
                <h4 class="footer__col-title">Rohy aingana</h4>
                <ul>
                    <li><a href="/">Fandraisana</a></li>
                    <li><a href="/about">Mombamomba</a></li>
                    <li><a href="/project">Fiompiana Tsara Kajy</a></li>
                    <li><a href="/marketplace">Marketplace</a></li>
                    <li><a href="/guide">Guide</a></li>
                    <li><a href="/forum">Forum</a></li>
                    <li><a href="/login">Hiditra</a></li>
                </ul>
            </div>

            <div class="footer__col">
                <h4 class="footer__col-title">Fiompiana</h4>
                <ul>
                    <li><a href="#">Omby</a></li>
                    <li><a href="#">Akoho</a></li>
                    <li><a href="#">Kisoa</a></li>
                    <li><a href="#">Trondro</a></li>
                </ul>
            </div>

            <div class="footer__col">
                <h4 class="footer__col-title">Fifandraisana</h4>
                <ul class="footer__contact">
                    <li><img src="assets/images/icon/mail.svg" alt=""> contact@eompy.mg</li>
                    <li><img src="assets/images/icon/phone.svg" alt=""> +261 34 00 000 00</li>
                    <li><img src="assets/images/icon/map-pin.png" alt="">Antananarivo, Madagascar</li>
                </ul>
            </div>

        </div>
    </div>

    <div class="footer__bottom">
        <span class="footer__copy">
            &copy; <?= date('Y') ?> e-ompy — Zo rehetra voatokana
        </span>
        <div class="footer__legal">
            <a href="#">Politika fiainana manokana</a>
            <a href="#">Fepetra fampiasana</a>
        </div>
    </div>
</footer>
<script>
    const burger   = document.getElementById('burger');
    const navLinks = document.getElementById('navLinks');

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
</script>
</body>
</html>