<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Mon App') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Candal&family=Cherish&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/app.css">
</head>
<body>
<nav class="navbar">
    <a class="navbar__brand" href="/">e-ompy</a>

    <ul class="navbar__links">
        <li><a href="/" class="active">Fandraisana</a></li>
        <li><a href="/about">Mombamomba</a></li>
        <li><a href="/contact">Fiompiana Tsara Kajy</a></li>
    </ul>

    <a class="navbar__login" href="/login">Hiditra</a>
</nav>
<main class="main">