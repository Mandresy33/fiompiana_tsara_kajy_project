<?php
// Labels lisibles par type de compte
$accountLabels = [
    'farmer'   => ['label' => 'Éleveur',         'icon' => '🌾'],
    'client'   => ['label' => 'Acheteur / Client','icon' => '🛒'],
    'supplier' => ['label' => 'Fournisseur',     'icon' => '📦'],
    'admin'    => ['label' => 'Administrateur',  'icon' => '⚙️'],
    'simple'   => ['label' => 'Utilisateur',     'icon' => '👤'],
];

$account = $accountLabels[$account_type] ?? $accountLabels['simple'];

$spaceUrl = match ($account_type) {
    'admin'    => '/admin/dashboard',
    'supplier' => '/supplier/dashboard',
    'farmer'   => '/farmer/projects',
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
        <p class="welcome__hello">Ravi de vous revoir,</p>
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
                Accéder à mon espace
            </a>
            <?php if ($spaceUrl !== '/marketplace'): ?>
                <a class="welcome__btn welcome__btn--outline" href="/marketplace">
                    Marketplace
                </a>
            <?php endif; ?>
            <a class="welcome__btn welcome__btn--outline" href="/logout">
                Se déconnecter
            </a>
        </div>

    </div>

</section>