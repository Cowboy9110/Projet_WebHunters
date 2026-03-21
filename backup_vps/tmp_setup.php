<?php
$pdo = new PDO('mysql:host=localhost;dbname=game_corner;charset=utf8mb4', 'gc_user', '***MOT-DE-PASSE-RETIRE***');

$pdo->exec("DELETE FROM users");
$pdo->exec("DELETE FROM roles");
$pdo->exec("INSERT INTO roles (id_role, role_name) VALUES (1, 'admin'), (2, 'user')");

$hash = password_hash('saJD7*sV0qM$kVSCEDhVs$Gd#hXxjghj', PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO users (username, email, password, created_at, id_role) VALUES (:username, :email, :password, NOW(), 1)");
$stmt->execute(['username' => 'imad', 'email' => 'imad.bouzalmata@protonmail.com', 'password' => $hash]);

echo "Roles:\n";
print_r($pdo->query('SELECT * FROM roles')->fetchAll(PDO::FETCH_ASSOC));
echo "User:\n";
print_r($pdo->query("SELECT id_user, username, email, id_role FROM users WHERE username = 'imad'")->fetchAll(PDO::FETCH_ASSOC));
