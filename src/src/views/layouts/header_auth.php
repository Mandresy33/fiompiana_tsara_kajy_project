<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'e-ompy') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap"
          rel="stylesheet">
     <link href="https://fonts.googleapis.com/css2?family=Candal&family=Cherish&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body class="body--auth">

<header class="header-auth">
    <a class="header-auth__logo" href="/">e-ompy</a>
    <a class="header-auth__market-link" href="/marketplace" title="Parcourir la marketplace sans compte">
        Hijery ny Marketplace
    </a>
</header>

<style>
/* Lien marketplace ajouté au header d'authentification.
   Styles minimaux en local car app.css n'a pas été fourni avec le code source. */
.header-auth{ display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap; }
.header-auth__market-link{
    font-size:.85rem;
    font-weight:600;
    color:#c8763a;
    text-decoration:none;
    border:1px solid #c8763a;
    border-radius:999px;
    padding:.4rem 1rem;
    transition:background .15s,color .15s;
}
.header-auth__market-link:hover{ background:#c8763a; color:#fff; }
</style>

<main class="login__main">