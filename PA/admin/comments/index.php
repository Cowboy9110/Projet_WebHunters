<?php
session_start();
require '../../config.php';


if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['id_role'], [1, 3])) {
    header('Location: /login.php');
    exit;
}

$status = $_GET['status'] ?? 'all';

$where = '';
$params = [];

if ($status !== 'all') {
    $where = "WHERE c.status = ?";
    $params[] = $status;
}

$stmt = $pdo->prepare("
    SELECT c.id_comment, c.content, c.status, c.created_at,
           u.username, r.title AS review_title
    FROM comments c
    JOIN users u ON u.id_user = c.id_user
    JOIN reviews r ON r.id_review = c.id_review
    $where
    ORDER BY c.created_at DESC
");
$stmt->execute($params);
$comments = $stmt->fetchAll();
?>

<h1>Commentaires</h1>


<a href="?status=all">Tous</a> |
<a href="?status=pending">En attente</a> |
<a href="?status=approved">Approuvés</a> |
<a href="?status=rejected">Rejetés</a>

<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Contenu</th>
        <th>Auteur</th>
        <th>Review</th>
        <th>Statut</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($comments as $c): ?>
        <tr>
            <td><?= $c['id_comment'] ?></td>
            <td><?= htmlspecialchars(substr($c['content'], 0, 50)) ?>...</td>
            <td><?= htmlspecialchars($c['username']) ?></td>
            <td><?= htmlspecialchars($c['review_title']) ?></td>
            <td><?= $c['status'] ?></td>
            <td>
                <a href="show.php?id=<?= $c['id_comment'] ?>">Voir</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>