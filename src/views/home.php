<section class="hero">

    <!-- Colonne gauche : grille de photos -->
    <div class="hero__photo">
        <img src="assets/images/heroImage.png" alt="heroImage">
    </div>
    <!-- Colonne droite : texte sur fond rose -->
    <div class="hero__text">
        <h1 class="hero__title"><?= htmlspecialchars($title) ?></h1>
        <p class="hero__subtitle"><?= htmlspecialchars($subtitle) ?></p>
        <p class="hero__description"><?= htmlspecialchars($description) ?></p>
    </div>

</section>