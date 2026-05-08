<?php
session_start();
require '../../config.php';

if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['id_role'], [1, 3])) {
    header('Location: /login.php');
    exit;
}

$id = $_GET['id'] ?? null;

$stmt = $pdo->prepare("
    SELECT c.*, u.username, r.title AS review_title
    FROM comments c
    JOIN users u ON u.id_user = c.id_user
    JOIN reviews r ON r.id_review = c.id_review
    WHERE c.id_comment = ?
");
$stmt->execute([$id]);
$comment = $stmt->fetch();

if (!$comment) {
    die("Commentaire introuvable");
}
?>

<h1>Détail commentaire</h1>

<p><strong>Auteur :</strong> <?= htmlspecialchars($comment['username']) ?></p>
<p><strong>Review :</strong> <?= htmlspecialchars($comment['review_title']) ?></p>
<p><strong>Statut :</strong> <?= $comment['status'] ?></p>
<p><strong>Date :</strong> <?= $comment['created_at'] ?></p>

<p><?= nl2br(htmlspecialchars($comment['content'])) ?></p>

<br>

<a href="moderate.php?action=approve&id=<?= $comment['id_comment'] ?>">✔ Approuver</a>
<a href="moderate.php?action=reject&id=<?= $comment['id_comment'] ?>">✘ Rejeter</a>
<a href="moderate.php?action=pending&id=<?= $comment['id_comment'] ?>">↺ Pending</a>
<a href="moderate.php?action=delete&id=<?= $comment['id_comment'] ?>" onclick="return confirm('Supprimer ?')">🗑 Supprimer</a>

<br><br>
<a href="index.php">Retour</a>