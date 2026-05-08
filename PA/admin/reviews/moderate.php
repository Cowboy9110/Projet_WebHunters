<?php
session_start();
require '../../config.php';

if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['id_role'], [1, 3])) {
    header('Location: /login.php');
    exit;
}

$action = $_GET['action'] ?? null;
$id     = $_GET['id'] ?? null;

if (!$id) {
    header('Location: index.php');
    exit;
}

if ($action === 'approve') {
    $pdo->prepare("UPDATE reviews SET status='approved' WHERE id_review=?")->execute([$id]);
}

if ($action === 'reject') {
    $pdo->prepare("UPDATE reviews SET status='rejected' WHERE id_review=?")->execute([$id]);
}

if ($action === 'pending') {
    $pdo->prepare("UPDATE reviews SET status='pending' WHERE id_review=?")->execute([$id]);
}

if ($action === 'delete') {
    $pdo->prepare("DELETE FROM reviews WHERE id_review=?")->execute([$id]);
}

header('Location: index.php');
exit;
