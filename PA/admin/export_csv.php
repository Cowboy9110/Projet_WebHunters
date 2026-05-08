<?php
session_start();
require '../../config.php';


if (!isset($_SESSION['user']) || $_SESSION['user']['id_role'] !== 1) {
    header('Location: /login.php');
    exit;
}


$per_page = 10;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $per_page;

$total = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_pages = ceil($total / $per_page);


$stmt = $pdo->prepare("
    SELECT u.id_user, u.username, u.email, r.role_name,u.created_at, u.last_login, u.is_active
    FROM users u
    JOIN roles r ON r.id_role = u.id_role
    ORDER BY u.id_user DESC
    LIMIT ? OFFSET ?
");

$stmt->bindValue(1, $per_page, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();

$users = $stmt->fetchAll();
?>


<div style="display:flex; justify-content:space-between; align-items:center;">
    <h1>👥 Utilisateurs</h1>
    <a href="export.php" style="padding:8px 14px; background:#28a745; color:white; text-decoration:none; border-radius:5px;">
        ⬇ Export CSV
    </a>
</div>


<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Pseudo</th>
        <th>Email</th>
        <th>Rôle</th>
        <th>Créé le</th>
        <th>Dernière connexion</th>
        <th>Statut</th>
    </tr>

    <?php foreach ($users as $u): ?>
        <tr>
            <td><?= $u['id_user'] ?></td>
            <td><?= htmlspecialchars($u['username']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= htmlspecialchars($u['role_name']) ?></td>
            <td><?= $u['created_at'] ?></td>
            <td><?= $u['last_login'] ?? 'Jamais' ?></td>
            <td><?= $u['is_active'] ? 'Actif' : 'Inactif' ?></td>
        </tr>
    <?php endforeach; ?>
</table>


<?php if ($total_pages > 1): ?>
    <div style="margin-top:20px;">
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <?php if ($i == $page): ?>
                <strong><?= $i ?></strong>
            <?php else: ?>
                <a href="?page=<?= $i ?>"><?= $i ?></a>
            <?php endif; ?>
        <?php endfor; ?>
    </div>
<?php endif; ?>

<?php
session_start();
require '../../config.php';


if (!isset($_SESSION['user']) || $_SESSION['user']['id_role'] !== 1) {
    header('Location: /login.php');
    exit;
}

$stmt = $pdo->query("
    SELECT u.id_user, u.username, u.email, r.role_name,
           u.created_at, u.last_login, u.is_active
    FROM users u
    JOIN roles r ON r.id_role = u.id_role
");

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);


header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=users.csv');

$output = fopen('php://output', 'w');


fputcsv($output, [
    'id',
    'pseudo',
    'email',
    'role',
    'created_at',
    'last_login',
    'is_active'
], ';');


foreach ($users as $u) {
    fputcsv($output, [
        $u['id_user'],
        $u['username'],
        $u['email'],
        $u['role_name'],
        $u['created_at'],
        $u['last_login'],
        $u['is_active'] ? 'oui' : 'non'
    ], ';');
}

fclose($output);
exit;
