<?php
// src/views/project.php
// Variables injectées par HomeController@project :
// $title, $description,
// $first_module_title,  $first_module_desc
// $second_module_title, $second_module_desc
// $third_module_title,  $third_module_desc
?>

<!-- ══════════════════════════════
     HERO PROJECT
══════════════════════════════ -->
<section class="proj-hero">

    <div class="proj-hero__bg-text" aria-hidden="true">TETIKASA</div>

    <div class="proj-hero__inner">
        <span class="proj-hero__eyebrow">Fiompiana tsara kajy &mdash; Platform</span>
        <h1 class="proj-hero__title"><?= htmlspecialchars($title) ?></h1>
        <p  class="proj-hero__desc"><?= htmlspecialchars($description) ?></p>
    </div>

    <!-- vague décorative bas -->
    <div class="proj-hero__wave" aria-hidden="true">
        <svg viewBox="0 0 1440 80" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,40 C360,80 1080,0 1440,40 L1440,80 L0,80 Z" fill="#fdfaf8"/>
        </svg>
    </div>
</section>

<!-- ══════════════════════════════
     INTRO PLATEFORME
══════════════════════════════ -->
<div class="proj-intro">
    <p class="proj-intro__label">Ny sampana telo</p>
    <div class="proj-intro__line"></div>
</div>

<!-- ══════════════════════════════
     MODULES
══════════════════════════════ -->
<section class="proj-modules">

    <!-- MODULE 1 — e-ompy (fond beige, image gauche) -->
    <article class="proj-module proj-module--light proj-module--img-left">
        <div class="proj-module__visual"
        style="background-image:url('assets/images/omby.png')" >
            <div class="proj-module__num" aria-hidden="true">01</div>
        </div>
        <div class="proj-module__content">
            <span class="proj-module__tag">Sampana 01</span>
            <h2 class="proj-module__title"><?= htmlspecialchars($first_module_title) ?></h2>
            <p  class="proj-module__desc"><?= htmlspecialchars($first_module_desc) ?></p>
            <div class="proj-module__features">
                <span>Fiompiana maoderina</span>
                <span>Mangarahara</span>
                <span>Tombony betsaka</span>
            </div>
        </div>
    </article>

    <!-- MODULE 2 — e-varotra (fond sombre, image droite) -->
    <article class="proj-module proj-module--dark proj-module--img-right">
        <div class="proj-module__content">
            <span class="proj-module__tag">Sampana 02</span>
            <h2 class="proj-module__title"><?= htmlspecialchars($second_module_title) ?></h2>
            <p  class="proj-module__desc"><?= htmlspecialchars($second_module_desc) ?></p>
            <div class="proj-module__features">
                <span>Fitaovana fiompiana</span>
                <span>Mpivarotra voamarina</span>
                <span>Vidim-barotra marina</span>
            </div>
            <div class="proj-module__cta" style="margin-top:1.5rem;">
                <a href="/marketplace" class="proj-cta__btn proj-cta__btn--primary">Hijery ny Marketplace</a>
            </div>
        </div>
        <div class="proj-module__visual"
        style="background-image:url('assets/images/evarotra.jpg')">
            <div class="proj-module__num" aria-hidden="true">02</div>
        </div>
    </article>

    <!-- MODULE 3 — e-vidy (fond beige) -->
    <article class="proj-module proj-module--light proj-module--img-left">
        <div class="proj-module__visual"
        style="background-image:url('assets/images/evidy.jpg')">
            <div class="proj-module__num" aria-hidden="true">03</div>
        </div>
        <div class="proj-module__content">
            <span class="proj-module__tag">Sampana 03</span>
            <h2 class="proj-module__title"><?= htmlspecialchars($third_module_title) ?></h2>
            <p  class="proj-module__desc"><?= htmlspecialchars($third_module_desc) ?></p>
            <div class="proj-module__features">
                <span>Vokatra mivantana</span>
                <span>Mpiompy voamarina</span>
                <span>Vidim-bidy marina</span>
            </div>
        </div>
    </article>

</section>

<!-- ══════════════════════════════
     CTA FINAL
══════════════════════════════ -->
<section class="proj-cta">
    <div class="proj-cta__inner">
        <h2 class="proj-cta__title">Vonona ve ianao?</h2>
        <p  class="proj-cta__sub">Midira amin'ny fiompiana tsara kajy ary ampiasao ny platform androany</p>
        <div class="proj-cta__actions">
            <a href="/register" class="proj-cta__btn proj-cta__btn--primary">Hamorona kaonty</a>
            <a href="/marketplace" class="proj-cta__btn proj-cta__btn--primary">Hijery ny Marketplace</a>
            <a href="/about"  class="proj-cta__btn proj-cta__btn--ghost">Mifandraisa aminay</a>
        </div>
    </div>
</section>