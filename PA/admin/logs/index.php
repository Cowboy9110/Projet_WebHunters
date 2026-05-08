<?php
session_start();
require '../../config.php';


if (!isset($_SESSION['user']) || $_SESSION['user']['id_role'] !== 1) {
    header('Location: /login.php');
    exit;
}



$filtre_action = trim($_GET['action'] ?? '');
$filtre_user   = trim($_GET['user'] ?? '');
$filtre_date   = trim($_GET['date'] ?? '');



$per_page = 20;
$page     = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset   = ($page - 1) * $per_page;






$conditions = [];
$params     = [];

if ($filtre_action) {
    $conditions[] = "l.action LIKE ?";
    $params[] = "%$filtre_action%";
}

if ($filtre_user) {
    $conditions[] = "u.username LIKE ?";
    $params[] = "%$filtre_user%";
}

if ($filtre_date) {
    $conditions[] = "DATE(l.created_at) = ?";
    $params[] = $filtre_date;
}

$where = $conditions ? "WHERE " . implode(" AND ", $conditions) : "";




$stmt = $pdo->prepare("
    SELECT COUNT(*) 
    FROM logs l
    LEFT JOIN users u ON u.id_user = l.id_user
    $where
");
$stmt->execute($params);
$total_logs  = $stmt->fetchColumn();
$total_pages = ceil($total_logs / $per_page);





$stmt = $pdo->prepare("
    SELECT l.*, u.username
    FROM logs l
    LEFT JOIN users u ON u.id_user = l.id_user
    $where
    ORDER BY l.created_at DESC
    LIMIT ? OFFSET ?
");

$i = 1;
foreach ($params as $p) {
    $stmt->bindValue($i++, $p);
}

$stmt->bindValue($i++, $per_page, PDO::PARAM_INT);
$stmt->bindValue($i++, $offset, PDO::PARAM_INT);

$stmt->execute();
$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);


$actions = $pdo->query("SELECT DISTINCT action FROM logs ORDER BY action")->fetchAll(PDO::FETCH_COLUMN);

function pagination_url($page, $filters)
{
    return '?' . http_build_query(array_filter(array_merge($filters, ['page' => $page])));
}

$filters = [
    'action' => $filtre_action,
    'user'   => $filtre_user,
    'date'   => $filtre_date
];
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Logs</title>
</head>

<body>

    <h1>Logs (<?= $total_logs ?>)</h1>

    <form method="GET">
        Action :
        <select name="action">
            <option value="">Toutes</option>
            <?php foreach ($actions as $a): ?>
                <option value="<?= $a ?>" <?= $filtre_action === $a ? 'selected' : '' ?>>
                    <?= $a ?>
                </option>
            <?php endforeach; ?>
        </select>

        User :
        <input type="text" name="user" value="<?= htmlspecialchars($filtre_user) ?>">

        Date :
        <input type="date" name="date" value="<?= $filtre_date ?>">

        <button>Filtrer</button>
    </form>

    <br>

    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Date</th>
            <th>Action</th>
            <th>User</th>
            <th>IP</th>
        </tr>

        <?php foreach ($logs as $log): ?>
            <tr>
                <td><?= $log['id_log'] ?></td>
                <td><?= $log['created_at'] ?></td>
                <td><?= htmlspecialchars($log['action']) ?></td>
                <td><?= $log['username'] ?? 'Anonyme' ?></td>
                <td><?= $log['ip_address'] ?? '-' ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <br>


    <?php if ($total_pages > 1): ?>
        <?php if ($page > 1): ?>
            <a href="<?= pagination_url($page - 1, $filters) ?>">←</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="<?= pagination_url($i, $filters) ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>

        <?php if ($page < $total_pages): ?>
            <a href="<?= pagination_url($page + 1, $filters) ?>">→</a>
        <?php endif; ?>
    <?php endif; ?>

</body>

</html>