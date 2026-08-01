<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'e-ompy') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Candal&family=Cherish&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/app.css">
    <link rel="stylesheet" href="/assets/css/auth.css">
</head>
<body class="body--auth">

<header class="header-auth">
    <a class="header-auth__logo" href="/">e-ompy</a>
    <a class="header-auth__market-link" href="/marketplace" title="Parcourir la marketplace sans compte">
        Découvrir la Marketplace
    </a>
</header>

<main class="login__main">