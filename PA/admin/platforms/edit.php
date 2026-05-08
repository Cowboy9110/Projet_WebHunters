<?php
session_start();
require '../../config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['id_role'] !== 1) {
    header('Location: /login.php');
    exit;
}

$id = $_GET['id'] ?? null;

$stmt = $pdo->prepare("SELECT * FROM platforms WHERE id_platform=?");
$stmt->execute([$id]);
$platform = $stmt->fetch();

if (!$platform) {
    die("Plateforme introuvable");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['platform_name']);

    $stmt = $pdo->prepare("UPDATE platforms SET platform_name=? WHERE id_platform=?");
    $stmt->execute([$name, $id]);

    header('Location: index.php');
    exit;
}
?>

<h1>Modifier</h1>

<form method="POST">
    <input type="text" name="platform_name" value="<?= htmlspecialchars($platform['platform_name']) ?>"><br><br>
    <button>Modifier</button>
</form>

<a href="index.php">Retour</a>