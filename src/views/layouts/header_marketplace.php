<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Marketplace — e-ompy') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Candal&family=Cherish&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/app.css">
    <link rel="stylesheet" href="/assets/css/marketplace.css">
</head>
<body>

<?php
// Nav adaptative : le visiteur peut naviguer et acheter sur la marketplace
// sans compte ; s'il est connecté, on lui montre son espace et ses commandes
// plutôt que le lien de connexion.
$isLoggedIn  = !empty($_SESSION['user_id']);
$accountType = $_SESSION['user_account_type'] ?? null;
$spaceUrl    = match ($accountType) {
    'supplier' => '/supplier/dashboard',
    'farmer'   => '/farmer/projects',
    'client'   => '/client/demands',
    default    => '/marketplace',
};
?>

<nav class="navbar">
    <a class="navbar__brand" href="/">e-vidy · Marketplace</a>

    <button class="navbar__burger" id="burger" aria-label="Menu">
        <span></span>
        <span></span>
        <span></span>
    </button>

    <ul class="navbar__links" id="navLinks">
        <li><a href="/">Accueil</a></li>
        <li><a href="/marketplace">Marketplace</a></li>
        <?php if ($isLoggedIn): ?>
            <li><a href="/marketplace/orders">Mes commandes</a></li>
            <li><a href="<?= htmlspecialchars($spaceUrl) ?>">Mon espace</a></li>
            <li class="navbar__login-mobile">
                <a href="/logout" class="navbar__login">Déconnexion</a>
            </li>
        <?php else: ?>
            <li class="navbar__login-mobile">
                <a href="/login" class="navbar__login">Connexion</a>
            </li>
        <?php endif; ?>
    </ul>

    <?php if ($isLoggedIn): ?>
        <a class="navbar__login navbar__login-desktop" href="/logout">Déconnexion</a>
    <?php else: ?>
        <a class="navbar__login navbar__login-desktop" href="/login">Connexion</a>
    <?php endif; ?>
</nav>

<main class="marketplace-main">