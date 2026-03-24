<?php
// header commun a toutes les pages du site
session_start();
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
<body class="text-light">

<nav class="navbar navbar-expand-lg navbar-dark navbar-violet">
    <div class="container-fluid px-3">
        <a class="navbar-brand fw-bold text-dark" href="/index.php">
            GAME<br>CORNER
        </a>

        <a href="/index.php" class="mx-auto">
            <img src="/assets/gamecorener_logo.webp" alt="Logo" height="50">
        </a>

        <div class="d-flex gap-2 align-items-center">
            <?php if (isset($_SESSION['username'])): ?>
                <span class="text-light"><?= $_SESSION['username'] ?></span>
                <a href="/deconnexion.php" class="btn btn-light btn-sm rounded-pill px-3">Déconnexion</a>
            <?php else: ?>
                <a href="/connexion.php" class="btn btn-light btn-sm rounded-pill px-3">Connexion</a>
                <a href="/inscription.php" class="btn btn-light btn-sm rounded-pill px-3">S'inscrire</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
