<?php // src/views/layouts/header_farmer.php ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'e-ompy') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Candal&family=Cherish&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/app.css">
    <link rel="stylesheet" href="/assets/css/farmer.css">
</head>
<body class="farmer-body">

<header class="farmer-header">
    <a class="header-auth__logo" href="/">
        e-ompy
    </a>
    <div class="farmer-header__right">
        <a href="/farmer/alerts" class="farmer-header__icon-btn" title="Alertes">
            <img src="/assets/images/icon/bell.svg" alt="Alertes" style="width:20px;height:20px;">
            <?php if (!empty($unread_alerts)): ?>
                <span class="farmer-header__badge"><?= (int)$unread_alerts ?></span>
            <?php endif; ?>
        </a>
        <div class="farmer-header__avatar"><?= strtoupper(substr($user_name ?? 'E', 0, 1)) ?></div>
        <span class="farmer-header__username"><?= htmlspecialchars($user_name ?? '') ?></span>
        <a href="/logout" class="farmer-header__icon-btn" title="Déconnexion">
            <img src="/assets/images/icon/log-out.svg" alt="Déconnexion" style="width:20px;height:20px;">
        </a>
    </div>
</header>

<div class="farmer-layout">
    <?php require __DIR__ . '/sidebar_farmer.php'; ?>
    <main class="farmer-main">
