<?php
// Labels lisibles par type de compte
$accountLabels = [
    'farmer'   => ['label' => 'Mpiompy',    'icon' => '🌾'],
    'client'   => ['label' => 'Mpividy',     'icon' => '🛒'],
    'supplier' => ['label' => 'Mpanome',     'icon' => '📦'],
    'admin'    => ['label' => 'Administrateur', 'icon' => '⚙️'],
    'simple'   => ['label' => 'Mpampiasa',   'icon' => '👤'],
];

$account = $accountLabels[$account_type] ?? $accountLabels['simple'];

// Destination principale selon le type de compte.
// Les comptes client/simple n'ont pas encore d'espace dédié : la Marketplace
// (achats, commandes) est leur point d'entrée le plus pertinent en attendant.
$spaceUrl = match ($account_type) {
    'farmer'   => '/farmer/projects',
    'supplier' => '/supplier/dashboard',
    'client'   => '/client/demands',
    default    => '/marketplace',
};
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
            <?= $account['icon'] ?> <?= htmlspecialchars($account['label']) ?>
        </span>

        <!-- Email -->
        <p class="welcome__email"><?= htmlspecialchars($email) ?></p>

        <!-- Séparateur -->
        <hr class="welcome__sep">

        <!-- Boutons -->
        <div class="welcome__actions">
            <a class="welcome__btn welcome__btn--primary" href="<?= htmlspecialchars($spaceUrl) ?>">
                Mankany amin'ny sehatro
            </a>
            <?php if ($spaceUrl !== '/marketplace'): ?>
                <a class="welcome__btn welcome__btn--outline" href="/marketplace">
                    Marketplace
                </a>
            <?php endif; ?>
            <a class="welcome__btn welcome__btn--outline" href="/logout">
                Hiala
            </a>
        </div>

    </div>

</section>