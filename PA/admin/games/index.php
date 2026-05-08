<?php
session_start();
require '../../config.php';


if (!isset($_SESSION['user']) || $_SESSION['user']['id_role'] !== 1) {
    header('Location: /login.php');
    exit;
}

$stmt = $pdo->query("SELECT * FROM games ORDER BY id_game DESC");
$games = $stmt->fetchAll();
?>

<h1>Jeux</h1>

<a href="add.php">+ Ajouter un jeu</a>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Titre</th>
        <th>Date</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($games as $g): ?>
        <tr>
            <td><?= $g['id_game'] ?></td>
            <td><?= htmlspecialchars($g['title']) ?></td>
            <td><?= $g['release_date'] ?></td>
            <td>
                <a href="edit.php?id=<?= $g['id_game'] ?>">Modifier</a>
                <a href="delete.php?id=<?= $g['id_game'] ?>" onclick="return confirm('Supprimer ?')">Supprimer</a>
            </td>
        </tr>
    <?php endforeach; ?>

</table>