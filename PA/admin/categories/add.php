<?php
session_start();
require '../../config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['id_role'] !== 1) {
    header('Location: /login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['category_name']);

    if (!empty($name)) {
        $stmt = $pdo->prepare("INSERT INTO categories (category_name) VALUES (?)");
        $stmt->execute([$name]);
    }

    header('Location: index.php');
    exit;
}
?>

<h1>Ajouter une catégorie</h1>

<form method="POST">
    <input type="text" name="category_name" placeholder="Nom" required><br><br>
    <button>Ajouter</button>
</form>

<a href="index.php">Retour</a>