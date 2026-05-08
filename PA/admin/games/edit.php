<?php
session_start();
require '../../config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['id_role'] !== 1) {
    header('Location: /login.php');
    exit;
}

$id = $_GET['id'] ?? null;

$stmt = $pdo->prepare("SELECT * FROM games WHERE id_game = ?");
$stmt->execute([$id]);
$game = $stmt->fetch();

if (!$game) {
    die("Jeu introuvable");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = $_POST['title'];
    $date  = $_POST['release_date'];

    $stmt = $pdo->prepare("UPDATE games SET title=?, release_date=? WHERE id_game=?");
    $stmt->execute([$title, $date, $id]);

    header('Location: index.php');
    exit;
}
?>

<h1>Modifier</h1>

<form method="POST">
    <input type="text" name="title" value="<?= htmlspecialchars($game['title']) ?>"><br><br>
    <input type="date" name="release_date" value="<?= $game['release_date'] ?>"><br><br>

    <button>Modifier</button>
</form>

<a href="index.php">Retour</a>