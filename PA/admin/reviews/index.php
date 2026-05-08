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
    $where = "WHERE r.status = ?";
    $params[] = $status;
}

$stmt = $pdo->prepare("
    SELECT r.id_review, r.title, r.status, r.created_at,
           u.username, g.title AS game_title
    FROM reviews r
    JOIN users u ON u.id_user = r.id_user
    JOIN games g ON g.id_game = r.id_game
    $where
    ORDER BY r.created_at DESC
");
$stmt->execute($params);
$reviews = $stmt->fetchAll();
?>

<h1>⭐ Reviews</h1>


<a href="?status=all">Toutes</a> |
<a href="?status=pending">En attente</a> |
<a href="?status=approved">Approuvées</a> |
<a href="?status=rejected">Rejetées</a>

<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Titre</th>
        <th>Jeu</th>
        <th>Auteur</th>
        <th>Statut</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($reviews as $r): ?>
        <tr>
            <td><?= $r['id_review'] ?></td>
            <td><?= htmlspecialchars($r['title']) ?></td>
            <td><?= htmlspecialchars($r['game_title']) ?></td>
            <td><?= htmlspecialchars($r['username']) ?></td>
            <td><?= $r['status'] ?></td>
            <td>
                <a href="show.php?id=<?= $r['id_review'] ?>">Voir</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>