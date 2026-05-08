<?php
session_start();
require '../../config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['id_role'] !== 1) {
    header('Location: /login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = $_POST['title'];
    $date  = $_POST['release_date'];

    $stmt = $pdo->prepare("INSERT INTO games (title, release_date) VALUES (?, ?)");
    $stmt->execute([$title, $date]);

    header('Location: index.php');
    exit;
}
?>

<h1>Ajouter un jeu</h1>

<form method="POST">
    <input type="text" name="title" placeholder="Titre" required><br><br>
    <input type="date" name="release_date" required><br><br>

    <button>Ajouter</button>
</form>

<a href="index.php">Retour</a>