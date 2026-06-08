<?php
// Labels lisibles par type de compte
$accountLabels = [
    'farmer'   => ['label' => 'Mpiompy',    'icon' => ''],
    'client'   => ['label' => 'Mpividy',     'icon' => '🛒'],
    'supplier' => ['label' => 'Mpanome',     'icon' => '📦'],
    'admin'    => ['label' => 'Administrateur', 'icon' => '⚙️'],
    'simple'   => ['label' => 'Mpampiasa',   'icon' => '👤'],
];

$account = $accountLabels[$account_type] ?? $accountLabels['simple'];
?>

<section class="welcome">

    <div class="welcome__card">

        <!-- Avatar initiales -->
        <div class="welcome__avatar">
            <?= strtoupper(substr($name, 0, 1)) ?>
        </div>

        <!-- Texte de bienvenue -->
        <p class="welcome__hello">Tongasoa indray,</p>
        <h1 class="welcome__name"><?= htmlspecialchars($name) ?></h1>

        <!-- Badge type de compte -->
        <span class="welcome__badge">
            <img src="/assets/images/icon/user-check.png" alt="Type de compte"> <?= htmlspecialchars($account['label']) ?>
        </span>

        <!-- Email -->
        <p class="welcome__email"><?= htmlspecialchars($email) ?></p>

        <!-- Séparateur -->
        <hr class="welcome__sep">

        <!-- Boutons -->
        <div class="welcome__actions">
            <a class="welcome__btn welcome__btn--primary" href="/dashboard">
                Mankany amin'ny tabilao
            </a>
            <a class="welcome__btn welcome__btn--outline" href="/logout">
                Hiala
            </a>
        </div>

    </div>

</section>