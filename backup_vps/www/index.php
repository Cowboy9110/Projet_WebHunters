<?php
// page d'accueil, on affiche les top users, les dernieres reviews et le wiki
$page_title = 'Accueil';
require_once 'includes/header.php';

$result = $pdo->query(
    "SELECT u.username, COUNT(rl.id_review) AS total_likes
     FROM users u
     LEFT JOIN reviews r ON r.id_user = u.id_user
     LEFT JOIN review_likes rl ON rl.id_review = r.id_review
     GROUP BY u.id_user
     ORDER BY total_likes DESC
     LIMIT 3"
);
$top_users = $result->fetchAll();

$result2 = $pdo->query(
    "SELECT r.title AS review_title, r.rating, u.username, g.title AS game_title
     FROM reviews r
     JOIN users u ON u.id_user = r.id_user
     JOIN games g ON g.id_game = r.id_game
     ORDER BY r.created_at DESC
     LIMIT 3"
);
$reviews = $result2->fetchAll();

$result3 = $pdo->query(
    "SELECT w.title, u.username
     FROM wiki_articles w
     JOIN users u ON u.id_user = w.id_user
     ORDER BY w.updated_at DESC
     LIMIT 3"
);
$wiki = $result3->fetchAll();
?>

<div class="text-center py-5 border-bottom border-secondary">
    <h1 class="fw-bold">Bienvenue sur <span style="color:#e94560;">Game Corner</span></h1>
    <p class="text-secondary">Reviews de jeux vidéo par des joueurs passionnés.</p>
</div>

<div class="container py-4">
    <div class="row g-4">

        <div class="col-lg-4">
            <h2 class="h5 fw-bold mb-3">Top Comptes</h2>
            <?php if (count($top_users) == 0): ?>
                <p class="text-secondary">Aucun compte pour l'instant.</p>
            <?php else: ?>
                <?php foreach ($top_users as $i => $user): ?>
                    <div class="gc-card p-3 mb-2 d-flex gap-3 align-items-center">
                        <span class="badge bg-danger">#<?= $i + 1 ?></span>
                        <div>
                            <strong><?= $user['username'] ?></strong><br>
                            <small class="text-secondary"><?= $user['total_likes'] ?> like(s)</small>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="col-lg-4">
            <h2 class="h5 fw-bold mb-3">Nouvelles Reviews</h2>
            <?php if (count($reviews) == 0): ?>
                <p class="text-secondary">Aucune review pour l'instant.</p>
            <?php else: ?>
                <?php foreach ($reviews as $review): ?>
                    <div class="gc-card p-3 mb-2">
                        <small class="text-secondary"><?= ($review['game_title']) ?></small><br>
                        <strong><?= ($review['review_title']) ?></strong><br>
                        <small class="text-secondary">Note : <?= $review['rating'] ?>/10 — <?= ($review['username']) ?></small>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="col-lg-4">
            <h2 class="h5 fw-bold mb-3">Dernières mises à jour Wiki</h2>
            <?php if (count($wiki) == 0): ?>
                <p class="text-secondary">Aucun article pour l'instant.</p>
            <?php else: ?>
                <?php foreach ($wiki as $article): ?>
                    <div class="gc-card p-3 mb-2">
                        <strong><?= ($article['title']) ?></strong><br>
                        <small class="text-secondary">par <?= ($article['username']) ?></small>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
