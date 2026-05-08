<?php
session_start();
require '../../config.php';

if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['id_role'], [1, 3])) {
    header('Location: /login.php');
    exit;
}

$id = $_GET['id'] ?? null;

$stmt = $pdo->prepare("
    SELECT r.*, u.username, g.title AS game_title
    FROM reviews r
    JOIN users u ON u.id_user = r.id_user
    JOIN games g ON g.id_game = r.id_game
    WHERE r.id_review = ?
");
$stmt->execute([$id]);
$review = $stmt->fetch();

if (!$review) {
    die("Review introuvable");
}
?>

<h1>Détail review</h1>

<p><strong>Jeu :</strong> <?= htmlspecialchars($review['game_title']) ?></p>
<p><strong>Auteur :</strong> <?= htmlspecialchars($review['username']) ?></p>
<p><strong>Statut :</strong> <?= $review['status'] ?></p>
<p><strong>Date :</strong> <?= $review['created_at'] ?></p>

<h3><?= htmlspecialchars($review['title']) ?></h3>

<p><?= nl2br(htmlspecialchars($review['content'])) ?></p>

<br>

<a href="moderate.php?action=approve&id=<?= $review['id_review'] ?>">✔ Approuver</a>
<a href="moderate.php?action=reject&id=<?= $review['id_review'] ?>">✘ Rejeter</a>
<a href="moderate.php?action=pending&id=<?= $review['id_review'] ?>">↺ Pending</a>
<a href="moderate.php?action=delete&id=<?= $review['id_review'] ?>" onclick="return confirm('Supprimer ?')">🗑 Supprimer</a>

<br><br>
<a href="index.php">Retour</a>