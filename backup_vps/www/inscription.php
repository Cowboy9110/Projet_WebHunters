<?php
// page d'inscription
$page_title = 'Inscription';
require_once 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (username, email, password, created_at, id_role) VALUES (:username, :email, :password, NOW(), 2)");
    $stmt->execute(['username' => $_POST['username'], 'email' => $_POST['email'], 'password' => $hash]);

    $_SESSION['user_id'] = $pdo->lastInsertId();
    $_SESSION['username'] = $_POST['username'];
    header('Location: /index.php');
    exit;
}
?>

<div class="container py-5">
    <div class="col-md-5 mx-auto">
        <h1 class="text-center mb-4">Inscription</h1>
        <div class="gc-card p-4">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nom d'utilisateur</label>
                    <input type="text" name="username" class="form-control bg-dark text-light border-secondary" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control bg-dark text-light border-secondary" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mot de passe</label>
                    <input type="password" name="password" class="form-control bg-dark text-light border-secondary" required>
                </div>
                <button type="submit" class="btn btn-danger w-100">Creer mon compte</button>
            </form>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
