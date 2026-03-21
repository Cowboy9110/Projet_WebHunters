<?php
// tableau de bord admin avec les stats du site
$page_title = 'Tableau de bord';
require_once 'includes/header.php';

$nb_utilisateurs = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$nb_jeux = $pdo->query("SELECT COUNT(*) FROM games")->fetchColumn();
$nb_reviews = $pdo->query("SELECT COUNT(*) FROM reviews")->fetchColumn();
?>

<div class="container py-4">

    <h1 class="mb-4">Tableau de bord</h1>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="gc-card p-3 text-center">
                <div class="fs-1 fw-bold" style="color: #e94560;"><?= $nb_utilisateurs ?></div>
                <div class="text-secondary">Utilisateurs</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="gc-card p-3 text-center">
                <div class="fs-1 fw-bold" style="color: #e94560;"><?= $nb_jeux ?></div>
                <div class="text-secondary">Jeux</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="gc-card p-3 text-center">
                <div class="fs-1 fw-bold" style="color: #e94560;"><?= $nb_reviews ?></div>
                <div class="text-secondary">Reviews</div>
            </div>
        </div>
    </div>

</div>

<?php require_once 'includes/footer.php'; ?>
