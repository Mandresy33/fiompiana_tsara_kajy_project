<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Mon App') ?></title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
<nav class="navbar">
    <a class="navbar__brand" href="/">MonApp</a>
    <ul class="navbar__links">
        <li><a href="/">Accueil</a></li>
        <li><a href="/about">À propos</a></li>
        <li><a href="/contact">Contact</a></li>
    </ul>
</nav>
<main class="main">