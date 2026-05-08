<?php
session_start();
require '../../config.php';


if (!isset($_SESSION['user']) || $_SESSION['user']['id_role'] !== 1) {
    header('Location: /login.php');
    exit;
}

$stmt = $pdo->query("SELECT * FROM platforms ORDER BY id_platform DESC");
$platforms = $stmt->fetchAll();
?>

<h1>Plateformes</h1>

<a href="add.php">+ Ajouter une plateforme</a>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($platforms as $p): ?>
        <tr>
            <td><?= $p['id_platform'] ?></td>
            <td><?= htmlspecialchars($p['platform_name']) ?></td>
            <td>
                <a href="edit.php?id=<?= $p['id_platform'] ?>">Modifier</a>
                <a href="delete.php?id=<?= $p['id_platform'] ?>" onclick="return confirm('Supprimer ?')">Supprimer</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>