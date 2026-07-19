<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'e-ompy') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Candal&family=Cherish&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/app.css">
    <link rel="stylesheet" href="/assets/css/project.css">
    <link rel="stylesheet" href="/assets/css/marketplace.css">
</head>
<body>

<nav class="navbar">
    <a class="navbar__brand" href="/">e-ompy</a>

    <button class="navbar__burger" id="burger" aria-label="Menu">
        <span></span>
        <span></span>
        <span></span>
    </button>

    <ul class="navbar__links" id="navLinks">
        <li><a href="/">Fandraisana</a></li>
        <li><a href="/about">Mombamomba</a></li>
        <li><a href="/project">Fiompiana Tsara Kajy</a></li>
        <li><a href="/marketplace">Marketplace</a></li>
        <li><a href="/guide">Guide</a></li>
        <li><a href="/forum">Forum</a></li>
        <li class="navbar__login-mobile">
            <a href="/login" class="navbar__login">Hiditra</a>
        </li>
    </ul>

    <a class="navbar__login navbar__login-desktop" href="/login">Hiditra</a>
</nav>

<main class="main">