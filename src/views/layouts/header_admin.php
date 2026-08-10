<?php // src/views/layouts/header_admin.php ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Administration — e-ompy') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Candal&family=Cherish&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/app.css">
    <link rel="stylesheet" href="/assets/css/farmer.css">
    <link rel="stylesheet" href="/assets/css/admin.css">
</head>
<body class="farmer-body">

<header class="farmer-header" style="background:#0f172a;">
    <a class="header-auth__logo" href="/admin/dashboard" style="color:#38bdf8; display:inline-flex; align-items:center; gap:0.6rem;">
        e-ompy <span class="admin-badge-head">Admin</span>
    </a>
    <div class="farmer-header__right">
        <a href="/marketplace" class="farmer-header__icon-btn" title="Marketplace">
            <img src="/assets/images/icon/market_place.png" alt="Marketplace" style="width:20px;height:20px;">
        </a>
        <div class="farmer-header__avatar" style="background:#ef4444; color:#fff;"><?= strtoupper(substr($user_name ?? 'A', 0, 1)) ?></div>
        <span class="farmer-header__username" style="color:#f8fafc;"><?= htmlspecialchars($user_name ?? 'Administrateur') ?></span>
        <a href="/logout" class="farmer-header__icon-btn" title="Déconnexion">
            <img src="/assets/images/icon/log-out.svg" alt="Déconnexion" style="width:20px;height:20px;">
        </a>
    </div>
</header>

<div class="farmer-layout">
    <?php require __DIR__ . '/sidebar_admin.php'; ?>
    <main class="farmer-main">
