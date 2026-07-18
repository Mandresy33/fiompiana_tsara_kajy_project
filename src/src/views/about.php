<!-- ── HERO ── -->
<section class="about-hero">
    <div class="about-hero__inner">
        <p class="about-hero__eyebrow">Fiompiana Tsara Kajy</p>
        <h1 class="about-hero__title"><?= htmlspecialchars($title) ?></h1>
        <p class="about-hero__desc"><?= htmlspecialchars($description) ?></p>
    </div>
    <div class="about-hero__bar"></div>
</section>
 
<!-- ── MISSIONS ── -->
<section class="section" aria-labelledby="mission-heading">
    <div class="section__header">
        <div>
            <p class="section__label"><?= htmlspecialchars($mission_title, ENT_QUOTES, 'UTF-8') ?></p>
            <h2 id="mission-heading" class="section__title">Ireo zavatra<br>ataonay</h2>
        </div>
    </div>
 
    <ul class="mission-grid" role="list">
        <?php foreach ($missions as $i => $m): ?>
        <li class="mission-card">
            <div class="mission-card__icon" aria-hidden="true">
                <img src="<?= htmlspecialchars($m['icon'], ENT_QUOTES, 'UTF-8') ?>" alt="icon" width="100px" height="100px">
            </div>
            <h3 class="mission-card__titre"><?= htmlspecialchars($m['titre'], ENT_QUOTES, 'UTF-8') ?></h3>
            <p class="mission-card__texte"><?= htmlspecialchars($m['texte'], ENT_QUOTES, 'UTF-8') ?></p>
        </li>
        <?php endforeach; ?>
    </ul>
</section>
 
<!-- ── VISIONS ── -->
<section class="vision-section" aria-labelledby="vision-heading">
    <div class="vision-section__inner">
        <div class="section__header">
            <div>
                <p class="section__label"><?= htmlspecialchars($vision_title, ENT_QUOTES, 'UTF-8') ?></p>
                <h2 id="vision-heading" class="section__title">Ny tanjona<br>ho tratrarina</h2>
            </div>
        </div>
 
        <ul class="vision-grid" role="list">
            <?php foreach ($visions as $i => $v): ?>
            <li class="vision-card">
                <div class="vision-card__icon" aria-hidden="true">
                    <img src="<?= htmlspecialchars($v['icon'], ENT_QUOTES, 'UTF-8') ?>" alt="icon">
                </div>
                <h3 class="vision-card__titre"><?= htmlspecialchars($v['titre'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p class="vision-card__texte"><?= htmlspecialchars($v['texte'], ENT_QUOTES, 'UTF-8') ?></p>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>