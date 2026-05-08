<?php
session_start();
require '../../config.php';


if (!isset($_SESSION['user']) || $_SESSION['user']['id_role'] !== 1) {
    header('Location: /login.php');
    exit;
}

$stmt = $pdo->query("SELECT * FROM categories ORDER BY id_category DESC");
$categories = $stmt->fetchAll();
?>

<h1> Catégories</h1>

<a href="add.php">+ Ajouter une catégorie</a>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($categories as $c): ?>
        <tr>
            <td><?= $c['id_category'] ?></td>
            <td><?= htmlspecialchars($c['category_name']) ?></td>
            <td>
                <a href="edit.php?id=<?= $c['id_category'] ?>">Modifier</a>
                <a href="delete.php?id=<?= $c['id_category'] ?>" onclick="return confirm('Supprimer ?')">Supprimer</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>