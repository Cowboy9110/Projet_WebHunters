<?php
// page de connexion
$page_title = 'Connexion';
require_once 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->execute(['email' => $_POST['email']]);
    $user = $stmt->fetch();

    if ($user && password_verify($_POST['password'], $user['password'])) {
        $_SESSION['user_id'] = $user['id_user'];
        $_SESSION['username'] = $user['username'];
        header('Location: /index.php');
        exit;
    }
}
?>

<div class="container py-5">
    <div class="col-md-5 mx-auto">
        <h1 class="text-center mb-4">Connexion</h1>
        <div class="gc-card p-4">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control bg-dark text-light border-secondary" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mot de passe</label>
                    <input type="password" name="password" class="form-control bg-dark text-light border-secondary" required>
                </div>
                <button type="submit" class="btn btn-danger w-100">Se connecter</button>
            </form>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
