<?php
// header commun a toutes les pages du site
require_once __DIR__ . '/../config/db.php';

if (!isset($page_title)) {
    $page_title = 'Game Corner';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="bg-dark text-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-black border-bottom border-secondary">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="/index.php">
            <img src="/assets/gamecorener_logo.webp" alt="Logo" height="40">
            GAME CORNER
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="/index.php">Accueil</a></li>
            </ul>

            <div class="d-flex gap-2">
                <a href="#" class="btn btn-outline-light btn-sm">Connexion</a>
                <a href="#" class="btn btn-danger btn-sm">S'inscrire</a>
            </div>
        </div>
    </div>
</nav>
