<?php
session_start();
require '../../config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['id_role'] !== 1) {
    header('Location: /login.php');
    exit;
}

$id = $_GET['id'] ?? null;

$stmt = $pdo->prepare("SELECT * FROM categories WHERE id_category=?");
$stmt->execute([$id]);
$cat = $stmt->fetch();

if (!$cat) {
    die("Catégorie introuvable");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['category_name']);

    $stmt = $pdo->prepare("UPDATE categories SET category_name=? WHERE id_category=?");
    $stmt->execute([$name, $id]);

    header('Location: index.php');
    exit;
}
?>

<h1>Modifier</h1>

<form method="POST">
    <input type="text" name="category_name" value="<?= htmlspecialchars($cat['category_name']) ?>"><br><br>
    <button>Modifier</button>
</form>

<a href="index.php">Retour</a>