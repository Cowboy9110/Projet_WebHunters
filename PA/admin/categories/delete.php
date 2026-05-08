<?php
session_start();
require '../../config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['id_role'] !== 1) {
    header('Location: /login.php');
    exit;
}

$id = $_GET['id'] ?? null;

$stmt = $pdo->prepare("DELETE FROM categories WHERE id_category=?");
$stmt->execute([$id]);

header('Location: index.php');
exit;
