<?php
session_start();
require '../../config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['id_role'] !== 1) {
    header('Location: /login.php');
    exit;
}

$id = $_GET['id'] ?? null;

$stmt = $pdo->prepare("DELETE FROM platforms WHERE id_platform=?");
$stmt->execute([$id]);

header('Location: index.php');
exit;
