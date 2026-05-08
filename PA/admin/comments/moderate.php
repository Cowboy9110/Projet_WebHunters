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
    $pdo->prepare("UPDATE comments SET status='approved' WHERE id_comment=?")->execute([$id]);
}

if ($action === 'reject') {
    $pdo->prepare("UPDATE comments SET status='rejected' WHERE id_comment=?")->execute([$id]);
}

if ($action === 'pending') {
    $pdo->prepare("UPDATE comments SET status='pending' WHERE id_comment=?")->execute([$id]);
}

if ($action === 'delete') {
    $pdo->prepare("DELETE FROM comments WHERE id_comment=?")->execute([$id]);
}

header('Location: index.php');
exit;
