<?php
// header du back office admin
require_once __DIR__ . '/../../config/db.php';

if (!isset($page_title)) {
    $page_title = 'Admin - Game Corner';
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

<nav class="navbar navbar-dark bg-black border-bottom border-secondary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/admin/index.php">
            <span style="color: #e94560;">GAME CORNER</span> — Administration
        </a>
        <a href="/index.php" class="btn btn-outline-light btn-sm">Retour au site</a>
    </div>
</nav>
