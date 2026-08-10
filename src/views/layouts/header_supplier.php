<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'e-ompy') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap"
          rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Candal&family=Cherish&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/app.css">
    <link rel="stylesheet" href="/assets/css/supplier.css">
    <link rel="stylesheet" href="/assets/css/store.css">
</head>
<body class="supplier-body">

<header class="supplier-header">
    <a class="header-auth__logo" href="/">
        e-varotra
    </a>
    <div class="supplier-header__right">
        <a href="/marketplace" class="supplier-header__icon-btn" title="Voir la Marketplace">
            <img src="/assets/images/icon/market_place.png" alt="Marketplace" style="width:20px;height:20px;">
        </a>
        <a href="#" class="supplier-header__icon-btn">
            <img src="/assets/images/icon/bell.svg" alt="Notifications" style="width:20px;height:20px;">
        </a>
        <div class="supplier-header__avatar"> <?= strtoupper(substr($user_name ?? 'F', 0, 1)) ?></div>
        <span class="supplier-header__username"><?= htmlspecialchars($user_name ?? '') ?></span>
        <a href="/logout" class="supplier-header__icon-btn" title="Déconnexion">
            <img src="/assets/images/icon/log-out.svg" alt="Déconnexion" style="width:20px;height:20px;">
        </a>
        <a href="#" class="supplier-header__icon-btn" title="Paramètres">
            <img src="/assets/images/icon/settings.svg" alt="Paramètres" style="width:20px;height:20px;">
        </a>
    </div>
</header>

<main class="supplier-main">